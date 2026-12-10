<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Support\Activity;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Symfony\Component\HttpFoundation\StreamedResponse;

class CustomerController extends Controller
{
    public function index(Request $request): View
    {
        $sort = in_array($request->input('sort'), ['name', 'company', 'enquiries_count', 'last_inquiry_at', 'created_at'], true) ? $request->input('sort') : 'last_inquiry_at';

        $customers = $this->filtered($request)->withCount('enquiries')
            ->orderBy($sort, $request->input('dir') === 'asc' ? 'asc' : 'desc')
            ->paginate(20)->withQueryString();

        return view('admin.customers.index', compact('customers'));
    }

    public function show(Customer $customer): View
    {
        $customer->load(['enquiries.product']);

        return view('admin.customers.show', [
            'customer' => $customer,
            'statusCounts' => $customer->enquiries->countBy('status'),
        ]);
    }

    public function edit(Customer $customer): View
    {
        return view('admin.customers.form', compact('customer'));
    }

    public function update(Request $request, Customer $customer): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:160', Rule::unique('customers')->ignore($customer->id)],
            'company' => ['nullable', 'string', 'max:160'],
            'phone' => ['nullable', 'string', 'max:40'],
            'country' => ['nullable', 'string', 'max:80'],
            'website' => ['nullable', 'url', 'max:255'],
            'address' => ['nullable', 'string', 'max:1000'],
            'notes' => ['nullable', 'string', 'max:5000'],
        ]);
        $data['email'] = strtolower($data['email']);

        $customer->update($data);
        Activity::log('customer.updated', "Updated customer {$customer->name}", $customer);

        return redirect()->route('admin.customers.show', $customer)->with('success', 'Customer saved.');
    }

    public function destroy(Customer $customer): RedirectResponse
    {
        $name = $customer->name;
        $customer->delete();
        Activity::log('customer.deleted', "Deleted customer {$name} (inquiries kept)");

        return redirect()->route('admin.customers.index')->with('success', "{$name} deleted. Their inquiries were kept.");
    }

    public function export(Request $request): StreamedResponse
    {
        $rows = $this->filtered($request)->withCount('enquiries')->orderBy('name')->get();
        Activity::log('customer.exported', "Exported {$rows->count()} customers to CSV");

        return response()->streamDownload(function () use ($rows) {
            $out = fopen('php://output', 'w');
            fputcsv($out, ['Name', 'Email', 'Company', 'Phone', 'Country', 'Inquiries', 'Last inquiry', 'Created']);
            foreach ($rows as $c) {
                fputcsv($out, array_map(fn ($v) => is_string($v) && preg_match('/^[=+\-@]/', $v) ? "'".$v : $v, [
                    $c->name, $c->email, $c->company, $c->phone, $c->country, $c->enquiries_count,
                    $c->last_inquiry_at?->format('Y-m-d'), $c->created_at?->format('Y-m-d'),
                ]));
            }
            fclose($out);
        }, 'customers-'.now()->format('Y-m-d').'.csv', ['Content-Type' => 'text/csv']);
    }

    protected function filtered(Request $request)
    {
        return Customer::query()->when($request->filled('q'), function ($q) use ($request) {
            $like = '%'.str_replace(['%', '_'], ['\%', '\_'], $request->input('q')).'%';
            $q->where(fn ($w) => $w->where('name', 'like', $like)->orWhere('email', 'like', $like)
                ->orWhere('company', 'like', $like)->orWhere('phone', 'like', $like));
        });
    }
}
