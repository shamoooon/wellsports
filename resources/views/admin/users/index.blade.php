@extends('admin.layouts.app')
@section('title', 'Staff accounts')

@section('content')
<div class="page-head">
  <div><h1>Staff accounts</h1><p>People who can sign in to this admin panel.</p></div>
  <div class="actions"><a class="btn btn-primary" href="{{ route('admin.users.create') }}"><x-admin.icon name="plus" size="sm" /> Add staff member</a></div>
</div>
<div class="card">
  <form class="toolbar" method="GET">
    <div class="search"><x-admin.icon name="search" size="sm" /><input class="input" type="search" name="q" value="{{ request('q') }}" placeholder="Name or email…"></div>
    <select class="select" name="role" data-autosubmit aria-label="Role"><option value="">All roles</option>@foreach ($roles as $r)<option value="{{ $r->id }}" @selected(request('role') == $r->id)>{{ $r->name }}</option>@endforeach</select>
  </form>
  <div class="table-wrap"><table class="table">
    <thead><tr><th>Name</th><th>Role</th><th>Status</th><th>Last sign-in</th><th class="actions"><span class="sr-only">Actions</span></th></tr></thead>
    <tbody>@forelse ($users as $user)
      <tr>
        <td><div class="flex"><span class="avatar">{{ $user->initials() }}</span><div><a class="t-title" href="{{ route('admin.users.edit', $user) }}">{{ $user->name }}</a> @if ($user->is(auth()->user()))<span class="badge plain tone-blue" style="height:18px;font-size:11px">You</span>@endif<div class="t-sub">{{ $user->email }}@if ($user->job_title) · {{ $user->job_title }}@endif</div></div></div></td>
        <td>{!! $user->role ? '<span class="badge plain tone-brand">'.e($user->role->name).'</span>' : '<span class="badge tone-amber">No role — cannot sign in</span>' !!}</td>
        <td>{!! $user->is_active ? '<span class="badge tone-green">Active</span>' : '<span class="badge tone-gray">Disabled</span>' !!}</td>
        <td class="muted">{{ $user->last_login_at?->diffForHumans() ?? 'Never' }}</td>
        <td class="actions">
          <a class="btn btn-secondary btn-sm" href="{{ route('admin.users.edit', $user) }}">Edit</a>
          @unless ($user->is(auth()->user()))
            <form method="POST" action="{{ route('admin.users.destroy', $user) }}" data-confirm="{{ $user->email }} will no longer be able to sign in." data-confirm-title="Delete account?">@csrf @method('DELETE')<button class="btn btn-ghost btn-icon btn-sm" type="submit" title="Delete"><x-admin.icon name="trash" size="sm" /></button></form>
          @endunless
        </td>
      </tr>
    @empty
      <tr><td colspan="5">@include('admin.partials.empty', ['icon' => 'users', 'title' => 'No accounts match'])</td></tr>
    @endforelse</tbody>
  </table></div>
  {{ $users->links() }}
</div>
@endsection
