@extends('admin.layouts.app')
@section('title', 'Roles & permissions')

@section('content')
<div class="page-head">
  <div><h1>Roles &amp; permissions</h1><p>Control which areas of the admin each staff member can access.</p></div>
  <div class="actions"><a class="btn btn-primary" href="{{ route('admin.roles.create') }}"><x-admin.icon name="plus" size="sm" /> New role</a></div>
</div>
<div class="grid g-2">
  @foreach ($roles as $role)
    <div class="card">
      <div class="card-head">
        <div><h3>{{ $role->name }} @if ($role->is_system)<span class="badge plain tone-gray" style="height:18px;font-size:11px">Built-in</span>@endif</h3><p>{{ $role->description }}</p></div>
        <div class="flex">
          <a class="btn btn-secondary btn-sm" href="{{ route('admin.roles.edit', $role) }}">Edit</a>
          @unless ($role->is_system)
            <form method="POST" action="{{ route('admin.roles.destroy', $role) }}" data-confirm="Delete the “{{ $role->name }}” role?" data-confirm-title="Delete role?">@csrf @method('DELETE')<button class="btn btn-ghost btn-icon btn-sm" type="submit" title="Delete"><x-admin.icon name="trash" size="sm" /></button></form>
          @endunless
        </div>
      </div>
      <div class="card-body">
        <div class="flex wrap-gap" style="gap:6px">
          @if ($role->isSuperAdmin())<span class="badge tone-brand">Full access to everything</span>
          @else
            @forelse ($role->permissions ?? [] as $perm)<span class="badge plain tone-gray">{{ config("admin.permissions.$perm.label", $perm) }}</span>@empty<span class="muted">No permissions</span>@endforelse
          @endif
        </div>
        <p class="muted mt-2">{{ $role->users_count }} {{ \Illuminate\Support\Str::plural('member', $role->users_count) }}</p>
      </div>
    </div>
  @endforeach
</div>
@endsection
