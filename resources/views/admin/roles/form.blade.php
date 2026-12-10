@extends('admin.layouts.app')
@section('title', $role->exists ? 'Edit '.$role->name : 'New role')

@section('content')
@php($granted = old('permissions', $role->permissions ?? []))
<div class="crumb"><a href="{{ route('admin.roles.index') }}">Roles</a> <x-admin.icon name="chevron-right" size="sm" /> {{ $role->exists ? $role->name : 'New role' }}</div>
<div class="page-head"><h1>{{ $role->exists ? $role->name : 'New role' }}</h1></div>
<form method="POST" action="{{ $role->exists ? route('admin.roles.update', $role) : route('admin.roles.store') }}" class="card" style="max-width:900px">
  @csrf @if ($role->exists) @method('PUT') @endif
  <div class="card-body">
    <div class="form-grid">
      <div class="field"><label for="name">Role name <span class="req">*</span></label><input class="input @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name', $role->name) }}" required>@error('name')<div class="error">{{ $message }}</div>@enderror</div>
      <div class="field"><label for="description">Description</label><input class="input" id="description" name="description" value="{{ old('description', $role->description) }}"></div>
    </div>
    @if ($role->exists && $role->isSuperAdmin())
      <div class="alert info mt-3"><x-admin.icon name="shield" /> Super Admin always has every permission. Only the name and description can be changed.</div>
    @else
      @foreach (collect(config('admin.permissions'))->groupBy('group', true) as $group => $perms)
        <div class="section-title mt-3">{{ $group }}</div>
        <div class="perm-grid">
          @foreach ($perms as $key => $perm)
            <label class="check"><input type="checkbox" name="permissions[]" value="{{ $key }}" @checked(in_array($key, $granted, true))><span>{{ $perm['label'] }}<small class="mono">{{ $key }}</small></span></label>
          @endforeach
        </div>
      @endforeach
    @endif
  </div>
  <div class="card-foot"><a class="btn btn-secondary" href="{{ route('admin.roles.index') }}">Cancel</a><button class="btn btn-primary" type="submit">Save role</button></div>
</form>
@endsection
