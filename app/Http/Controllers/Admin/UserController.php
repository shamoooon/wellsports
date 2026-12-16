<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Role;
use App\Models\User;
use App\Support\Activity;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class UserController extends Controller
{
    public function index(Request $request): View
    {
        $users = User::with('role')
            ->when($request->filled('q'), fn ($q) => $q->where(fn ($w) => $w->where('name', 'like', '%'.$request->input('q').'%')->orWhere('email', 'like', '%'.$request->input('q').'%')))
            ->when($request->filled('role'), fn ($q) => $q->where('role_id', $request->input('role')))
            ->orderBy('name')->paginate(20)->withQueryString();

        return view('admin.users.index', ['users' => $users, 'roles' => Role::orderBy('name')->get()]);
    }

    public function create(): View
    {
        return view('admin.users.form', ['user' => new User(['is_active' => true]), 'roles' => Role::orderBy('name')->get()]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        if ($denied = $this->guardSuperAdmin($request, null, $data)) {
            return $denied;
        }
        $user = User::create($data);
        Activity::log('user.created', "Created staff account {$user->email} ({$user->role?->name})", $user);

        return redirect()->route('admin.users.index')->with('success', "Account created for {$user->name}.");
    }

    public function edit(User $user): View
    {
        return view('admin.users.form', [
            'user' => $user,
            'roles' => Role::orderBy('name')->get(),
            'activity' => $user->activities()->latest('id')->limit(10)->get(),
        ]);
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        $data = $this->validated($request, $user);
        if ($denied = $this->guardSuperAdmin($request, $user, $data)) {
            return $denied;
        }

        if ($user->is($request->user()) && (! $data['is_active'] || (int) $data['role_id'] !== (int) $user->role_id)) {
            return back()->withInput()->with('error', 'You cannot deactivate yourself or change your own role.');
        }
        if ($this->wouldRemoveLastSuperAdmin($user, $data)) {
            return back()->withInput()->with('error', 'At least one active Super Admin must remain.');
        }

        $user->update($data);
        Activity::log('user.updated', "Updated staff account {$user->email}", $user, ['changed' => array_keys($user->getChanges())]);

        return redirect()->route('admin.users.edit', $user)->with('success', 'Account saved.');
    }

    public function destroy(Request $request, User $user): RedirectResponse
    {
        if ($user->is($request->user())) {
            return back()->with('error', 'You cannot delete your own account.');
        }
        if ($denied = $this->guardSuperAdmin($request, $user)) {
            return $denied;
        }
        if ($this->wouldRemoveLastSuperAdmin($user, ['is_active' => false])) {
            return back()->with('error', 'At least one active Super Admin must remain.');
        }

        $email = $user->email;
        $user->delete();
        Activity::log('user.deleted', "Deleted staff account {$email}");

        return redirect()->route('admin.users.index')->with('success', "{$email} deleted.");
    }

    /**
     * Staff who can manage users but are not Super Admins must not be able to
     * create, promote, edit or delete Super Admin accounts: that would let
     * them take over full access.
     */
    protected function guardSuperAdmin(Request $request, ?User $user, array $data = []): ?RedirectResponse
    {
        if ($request->user()->isSuperAdmin()) {
            return null;
        }
        $grantsSuper = isset($data['role_id']) && Role::find($data['role_id'])?->isSuperAdmin();
        if ($grantsSuper || $user?->isSuperAdmin()) {
            return back()->withInput()->with('error', 'Only a Super Admin can manage Super Admin accounts.');
        }

        return null;
    }

    protected function wouldRemoveLastSuperAdmin(User $user, array $data): bool
    {
        if (! $user->isSuperAdmin() || ! $user->is_active) {
            return false;
        }
        $stillSuper = ($data['is_active'] ?? true) && Role::find($data['role_id'] ?? $user->role_id)?->isSuperAdmin();
        if ($stillSuper) {
            return false;
        }

        $superRoleIds = Role::all()->filter->isSuperAdmin()->pluck('id');

        return User::whereIn('role_id', $superRoleIds)->where('is_active', true)->whereKeyNot($user->id)->doesntExist();
    }

    protected function validated(Request $request, ?User $user = null): array
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:160', Rule::unique('users')->ignore($user?->id)],
            'job_title' => ['nullable', 'string', 'max:120'],
            'role_id' => ['required', 'exists:roles,id'],
            'password' => [$user ? 'nullable' : 'required', 'confirmed', Password::min(8)->mixedCase()->numbers()],
        ]);
        $data['email'] = strtolower($data['email']);
        $data['is_active'] = $request->boolean('is_active');

        if (blank($data['password'] ?? null)) {
            unset($data['password']);
        }

        return $data;
    }
}
