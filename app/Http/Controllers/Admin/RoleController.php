<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Role;
use App\Support\Activity;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class RoleController extends Controller
{
    public function index(): View
    {
        return view('admin.roles.index', ['roles' => Role::withCount('users')->orderBy('name')->get()]);
    }

    public function create(): View
    {
        return view('admin.roles.form', ['role' => new Role(['permissions' => ['dashboard.view']])]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $data['slug'] = Role::where('slug', $slug = Str::slug($data['name']))->exists() ? $slug.'-'.Str::lower(Str::random(4)) : $slug;
        $role = Role::create($data);
        Activity::log('role.created', "Created role “{$role->name}”", $role);

        return redirect()->route('admin.roles.index')->with('success', 'Role created.');
    }

    public function edit(Role $role): View
    {
        return view('admin.roles.form', compact('role'));
    }

    public function update(Request $request, Role $role): RedirectResponse
    {
        if ($role->isSuperAdmin()) {
            $role->update($request->validate(['name' => ['required', 'string', 'max:80'], 'description' => ['nullable', 'string', 'max:255']]));
        } else {
            $role->update($this->validated($request));
        }
        Activity::log('role.updated', "Updated role “{$role->name}”", $role, ['permissions' => $role->permissions]);

        return redirect()->route('admin.roles.index')->with('success', 'Role saved.');
    }

    public function destroy(Role $role): RedirectResponse
    {
        if ($role->is_system) {
            return back()->with('error', 'Built-in roles cannot be deleted.');
        }
        if ($role->users()->exists()) {
            return back()->with('error', 'Reassign this role’s users before deleting it.');
        }

        $role->delete();
        Activity::log('role.deleted', "Deleted role “{$role->name}”");

        return redirect()->route('admin.roles.index')->with('success', 'Role deleted.');
    }

    protected function validated(Request $request): array
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:80'],
            'description' => ['nullable', 'string', 'max:255'],
            'permissions' => ['nullable', 'array'],
            'permissions.*' => [Rule::in(array_keys(config('admin.permissions')))],
        ]);
        $data['permissions'] = array_values($data['permissions'] ?? []);

        return $data;
    }
}
