<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class ActivityLogController extends Controller
{
    public function index(Request $request): View
    {
        $logs = ActivityLog::with('user')
            ->when($request->filled('user'), fn ($q) => $q->where('user_id', $request->input('user')))
            ->when($request->filled('module'), fn ($q) => $q->where('action', 'like', $request->input('module').'.%'))
            ->when($request->filled('q'), fn ($q) => $q->where('description', 'like', '%'.$request->input('q').'%'))
            ->when($request->filled('from'), fn ($q) => $q->whereDate('created_at', '>=', $request->date('from')))
            ->when($request->filled('to'), fn ($q) => $q->whereDate('created_at', '<=', $request->date('to')))
            ->latest('id')->paginate(30)->withQueryString();

        return view('admin.activity.index', [
            'logs' => $logs,
            'users' => User::whereNotNull('role_id')->orderBy('name')->get(),
            'modules' => ActivityLog::query()->pluck('action')->map(fn ($a) => explode('.', $a)[0])->unique()->sort()->values(),
        ]);
    }
}
