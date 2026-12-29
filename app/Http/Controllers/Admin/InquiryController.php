<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Mail\InquiryReply;
use App\Models\Enquiry;
use App\Models\User;
use App\Support\Activity;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Throwable;

class InquiryController extends Controller
{
    public function index(Request $request): View
    {
        $inquiries = $this->filtered($request)->with(['product', 'assignee'])
            ->paginate((int) $request->input('per_page', 20))->withQueryString();

        return view('admin.inquiries.index', [
            'inquiries' => $inquiries,
            'statusCounts' => Enquiry::selectRaw('status, COUNT(*) as total')->groupBy('status')->pluck('total', 'status'),
            'total' => Enquiry::count(),
            'staff' => User::whereNotNull('role_id')->where('is_active', true)->orderBy('name')->get(),
        ]);
    }

    public function show(Enquiry $inquiry): View
    {
        if (! $inquiry->read_at) {
            $inquiry->forceFill(['read_at' => now()])->saveQuietly();
        }

        $inquiry->load(['product.images', 'customer', 'assignee', 'activities.user']);

        return view('admin.inquiries.show', [
            'inquiry' => $inquiry,
            'staff' => User::whereNotNull('role_id')->where('is_active', true)->orderBy('name')->get(),
            'otherInquiries' => $inquiry->customer_id
                ? Enquiry::where('customer_id', $inquiry->customer_id)->whereKeyNot($inquiry->id)->latest()->limit(5)->get()
                : collect(),
            'prev' => Enquiry::where('id', '>', $inquiry->id)->orderBy('id')->value('id'),
            'next' => Enquiry::where('id', '<', $inquiry->id)->orderByDesc('id')->value('id'),
        ]);
    }

    public function update(Request $request, Enquiry $inquiry): RedirectResponse
    {
        $data = $request->validate([
            'status' => ['required', Rule::in(array_keys(config('admin.inquiry_statuses')))],
            'assigned_to' => ['nullable', 'exists:users,id'],
        ]);

        $changes = [];
        if ($data['status'] !== $inquiry->status) {
            $changes[] = ['type' => 'status', 'body' => "Status changed from {$inquiry->statusLabel()} to ".config("admin.inquiry_statuses.{$data['status']}.label"), 'meta' => ['from' => $inquiry->status, 'to' => $data['status']]];
        }
        if ((int) ($data['assigned_to'] ?? 0) !== (int) $inquiry->assigned_to) {
            $name = $data['assigned_to'] ? User::find($data['assigned_to'])?->name : null;
            $changes[] = ['type' => 'assigned', 'body' => $name ? "Assigned to {$name}" : 'Unassigned'];
        }

        $inquiry->update(['status' => $data['status'], 'assigned_to' => $data['assigned_to'] ?? null]);

        foreach ($changes as $change) {
            $inquiry->activities()->create($change + ['user_id' => $request->user()->id]);
        }

        if ($changes) {
            Activity::log('inquiry.updated', "Updated {$inquiry->reference()} — ".collect($changes)->pluck('body')->implode('; '), $inquiry);
        }

        return back()->with('success', $changes ? 'Inquiry updated.' : 'No changes to save.');
    }

    public function note(Request $request, Enquiry $inquiry): RedirectResponse
    {
        $data = $request->validate(['body' => ['required', 'string', 'max:5000']]);

        $inquiry->activities()->create(['type' => 'note', 'body' => $data['body'], 'user_id' => $request->user()->id]);
        Activity::log('inquiry.note', "Added a note to {$inquiry->reference()}", $inquiry);

        return back()->with('success', 'Note added.');
    }

    public function reply(Request $request, Enquiry $inquiry): RedirectResponse
    {
        $data = $request->validate([
            'subject' => ['required', 'string', 'max:200'],
            'body' => ['required', 'string', 'max:10000'],
            'mark_quoted' => ['nullable', 'boolean'],
        ]);

        try {
            Mail::to($inquiry->email, $inquiry->name)->send(new InquiryReply($inquiry, $data['subject'], $data['body'], $request->user()->name));
        } catch (Throwable $e) {
            report($e);

            return back()->withInput()->with('error', 'The email could not be sent: '.$e->getMessage().' Check Settings → Email.');
        }

        $inquiry->activities()->create([
            'type' => 'reply',
            'body' => $data['body'],
            'meta' => ['subject' => $data['subject'], 'to' => $inquiry->email],
            'user_id' => $request->user()->id,
        ]);

        $newStatus = $request->boolean('mark_quoted') ? 'quoted' : ($inquiry->status === 'new' ? 'in_progress' : null);
        if ($newStatus && $newStatus !== $inquiry->status) {
            $inquiry->activities()->create([
                'type' => 'status', 'user_id' => $request->user()->id,
                'body' => "Status changed from {$inquiry->statusLabel()} to ".config("admin.inquiry_statuses.{$newStatus}.label"),
            ]);
            $inquiry->update(['status' => $newStatus]);
        }

        Activity::log('inquiry.replied', "Emailed a reply to {$inquiry->email} for {$inquiry->reference()}", $inquiry);

        return back()->with('success', 'Reply sent to '.$inquiry->email.'.');
    }

    public function attachment(Enquiry $inquiry)
    {
        abort_unless($inquiry->artwork_path && Storage::disk('public')->exists($inquiry->artwork_path), 404);

        return Storage::disk('public')->download($inquiry->artwork_path, $inquiry->reference().'-'.basename($inquiry->artwork_path));
    }

    /**
     * Download a file uploaded with a kit builder request (crest, sponsor logo…).
     */
    public function file(Enquiry $inquiry, int $index)
    {
        $file = $inquiry->kitFiles()[$index] ?? null;
        abort_unless($file, 404);
        $disk = Storage::disk($file['disk'] ?? 'public');
        abort_unless($disk->exists($file['path']), 404);

        $name = $inquiry->reference().'-'.preg_replace('/[^A-Za-z0-9._-]+/', '-', $file['name'] ?: basename($file['path']));

        if (request()->boolean('inline') && Enquiry::isImagePath($file['path'])) {
            return $disk->response($file['path'], $name, ['Content-Security-Policy' => "default-src 'none'; style-src 'unsafe-inline'"]);
        }

        return $disk->download($file['path'], $name);
    }

    private function deleteFiles(Enquiry $inquiry): void
    {
        // Paths are unique per upload, so clearing both disks only removes this inquiry's files.
        foreach (['public', 'local'] as $disk) {
            Storage::disk($disk)->delete($inquiry->storedFilePaths());
        }
    }

    public function destroy(Enquiry $inquiry): RedirectResponse
    {
        $ref = $inquiry->reference();
        $this->deleteFiles($inquiry);
        $inquiry->delete();
        Activity::log('inquiry.deleted', "Deleted inquiry {$ref}");

        return redirect()->route('admin.inquiries.index')->with('success', "{$ref} deleted.");
    }

    public function bulk(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'action' => ['required', Rule::in([...array_keys(config('admin.inquiry_statuses')), 'read', 'unread', 'delete'])],
            'ids' => ['required', 'array', 'min:1'],
            'ids.*' => ['integer'],
        ]);

        $items = Enquiry::whereIn('id', $data['ids'])->get();

        foreach ($items as $inquiry) {
            match ($data['action']) {
                'read' => $inquiry->forceFill(['read_at' => $inquiry->read_at ?? now()])->saveQuietly(),
                'unread' => $inquiry->forceFill(['read_at' => null])->saveQuietly(),
                'delete' => (function () use ($inquiry) {
                    $this->deleteFiles($inquiry);
                    $inquiry->delete();
                })(),
                default => (function () use ($inquiry, $data, $request) {
                    if ($inquiry->status !== $data['action']) {
                        $inquiry->activities()->create([
                            'type' => 'status', 'user_id' => $request->user()->id,
                            'body' => "Status changed from {$inquiry->statusLabel()} to ".config("admin.inquiry_statuses.{$data['action']}.label"),
                        ]);
                        $inquiry->update(['status' => $data['action']]);
                    }
                })(),
            };
        }

        Activity::log('inquiry.bulk', "Bulk “{$data['action']}” applied to {$items->count()} inquiry(ies)", null, ['ids' => $data['ids']]);

        return back()->with('success', "Updated {$items->count()} inquiry(ies).");
    }

    public function export(Request $request): StreamedResponse
    {
        $rows = $this->filtered($request)->with('product')->get();
        Activity::log('inquiry.exported', "Exported {$rows->count()} inquiries to CSV");

        return response()->streamDownload(function () use ($rows) {
            $out = fopen('php://output', 'w');
            fputcsv($out, ['Reference', 'Date', 'Type', 'Status', 'Name', 'Email', 'Phone', 'Club / company', 'Sport', 'Product', 'Quantity', 'Shipping', 'Details']);
            foreach ($rows as $e) {
                fputcsv($out, array_map(fn ($v) => is_string($v) && preg_match('/^[=+\-@]/', $v) ? "'".$v : $v, [
                    $e->reference(), $e->created_at?->format('Y-m-d H:i'), $e->typeLabel(), $e->statusLabel(), $e->name, $e->email, $e->phone,
                    $e->club, $e->sport, $e->product?->name, $e->quantity, $e->shippingLabel(), $e->details,
                ]));
            }
            fclose($out);
        }, 'inquiries-'.now()->format('Y-m-d').'.csv', ['Content-Type' => 'text/csv']);
    }

    protected function filtered(Request $request)
    {
        return Enquiry::query()
            ->when($request->filled('q'), function ($q) use ($request) {
                $like = '%'.str_replace(['%', '_'], ['\%', '\_'], $request->input('q')).'%';
                $q->where(fn ($w) => $w->where('name', 'like', $like)->orWhere('email', 'like', $like)
                    ->orWhere('club', 'like', $like)->orWhere('details', 'like', $like)->orWhere('phone', 'like', $like));
            })
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->input('status')))
            ->when($request->filled('type'), fn ($q) => $q->where('type', $request->input('type')))
            ->when($request->filled('assigned'), fn ($q) => $request->input('assigned') === 'none' ? $q->whereNull('assigned_to') : $q->where('assigned_to', $request->input('assigned')))
            ->when($request->input('unread') === '1', fn ($q) => $q->whereNull('read_at'))
            ->when($request->filled('from'), fn ($q) => $q->whereDate('created_at', '>=', $request->date('from')))
            ->when($request->filled('to'), fn ($q) => $q->whereDate('created_at', '<=', $request->date('to')))
            ->latest('id');
    }
}
