<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Enquiry;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

/**
 * Submissions from the kit builder page. Each one is an enquiry, so the
 * full workflow (status, notes, replies) lives on the inquiry screen.
 */
class KitRequestController extends Controller
{
    public function index(Request $request): View
    {
        $base = Enquiry::query()->whereIn('type', Enquiry::KIT_TYPES);

        $requests = (clone $base)
            ->when($request->filled('type') && in_array($request->input('type'), Enquiry::KIT_TYPES, true), fn ($q) => $q->where('type', $request->input('type')))
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->input('status')))
            ->when($request->filled('sport'), fn ($q) => $q->where('sport', $request->input('sport')))
            ->when($request->filled('q'), function ($q) use ($request) {
                $like = '%'.str_replace(['%', '_'], ['\%', '\_'], $request->input('q')).'%';
                $q->where(fn ($w) => $w->where('name', 'like', $like)->orWhere('email', 'like', $like)->orWhere('club', 'like', $like)->orWhere('details', 'like', $like));
            })
            ->with('assignee')
            ->latest('id')
            ->paginate(20)->withQueryString();

        return view('admin.kit-builder.requests.index', [
            'requests' => $requests,
            'typeCounts' => (clone $base)->selectRaw('type, COUNT(*) as total')->groupBy('type')->pluck('total', 'type'),
            'stats' => [
                'total' => (clone $base)->count(),
                'new' => (clone $base)->where('status', 'new')->count(),
                'month' => (clone $base)->where('created_at', '>=', now()->startOfMonth())->count(),
                'value' => (float) (clone $base)->whereNotIn('status', ['spam', 'closed'])->sum('estimated_total'),
            ],
            'sports' => (clone $base)->whereNotNull('sport')->distinct()->orderBy('sport')->pluck('sport'),
        ]);
    }
}
