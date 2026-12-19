<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Redirect;
use App\Support\Activity;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class RedirectController extends Controller
{
    public function index(Request $request): View
    {
        return view('admin.seo.redirects', [
            'redirects' => Redirect::when($request->filled('q'), fn ($q) => $q->where('from_path', 'like', '%'.$request->input('q').'%')->orWhere('to_path', 'like', '%'.$request->input('q').'%'))
                ->latest('id')->paginate(25)->withQueryString(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $redirect = Redirect::create($data);
        Activity::log('redirect.created', "Created redirect {$redirect->from_path} → {$redirect->to_path}", $redirect);

        return back()->with('success', 'Redirect created.');
    }

    public function update(Request $request, Redirect $redirect): RedirectResponse
    {
        $redirect->update($this->validated($request, $redirect));
        Activity::log('redirect.updated', "Updated redirect {$redirect->from_path} → {$redirect->to_path}", $redirect);

        return back()->with('success', 'Redirect saved.');
    }

    public function destroy(Redirect $redirect): RedirectResponse
    {
        $redirect->delete();
        Activity::log('redirect.deleted', "Deleted redirect {$redirect->from_path}");

        return back()->with('success', 'Redirect deleted.');
    }

    protected function validated(Request $request, ?Redirect $redirect = null): array
    {
        $request->merge(['from_path' => $request->filled('from_path') ? Redirect::normalisePath($request->input('from_path')) : null]);

        $data = $request->validate([
            'from_path' => ['required', 'string', 'max:255', 'not_in:/', Rule::unique('redirects', 'from_path')->ignore($redirect?->id), function ($attr, $value, $fail) {
                if (str_starts_with($value, '/admin')) {
                    $fail('Admin URLs cannot be redirected.');
                }
            }],
            'to_path' => ['required', 'string', 'max:255', 'different:from_path'],
            'status_code' => ['required', Rule::in([301, 302])],
        ], ['from_path.not_in' => 'The homepage cannot be redirected.']);

        if (! str_starts_with($data['to_path'], 'http')) {
            $data['to_path'] = '/'.ltrim($data['to_path'], '/');
        }

        return $data;
    }
}
