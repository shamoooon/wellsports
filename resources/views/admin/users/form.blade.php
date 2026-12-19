@extends('admin.layouts.app')
@section('title', $user->exists ? 'Edit '.$user->name : 'New staff member')

@section('content')
<div class="crumb"><a href="{{ route('admin.users.index') }}">Staff accounts</a> <x-admin.icon name="chevron-right" size="sm" /> {{ $user->exists ? $user->name : 'New' }}</div>
<div class="page-head"><h1>{{ $user->exists ? $user->name : 'New staff member' }}</h1></div>
<div class="grid g-main">
  <form method="POST" action="{{ $user->exists ? route('admin.users.update', $user) : route('admin.users.store') }}" class="card">
    @csrf @if ($user->exists) @method('PUT') @endif
    <div class="card-body"><div class="form-grid">
      <div class="field"><label for="name">Full name <span class="req">*</span></label><input class="input @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name', $user->name) }}" required>@error('name')<div class="error">{{ $message }}</div>@enderror</div>
      <div class="field"><label for="email">Email <span class="req">*</span></label><input class="input @error('email') is-invalid @enderror" id="email" type="email" name="email" value="{{ old('email', $user->email) }}" required autocomplete="off">@error('email')<div class="error">{{ $message }}</div>@enderror</div>
      <div class="field"><label for="job_title">Job title</label><input class="input" id="job_title" name="job_title" value="{{ old('job_title', $user->job_title) }}"></div>
      <div class="field"><label for="role_id">Role <span class="req">*</span></label>
        <select class="select @error('role_id') is-invalid @enderror" id="role_id" name="role_id" required><option value="">Choose a role…</option>@foreach ($roles as $r)<option value="{{ $r->id }}" @selected(old('role_id', $user->role_id) == $r->id)>{{ $r->name }}</option>@endforeach</select>
        @error('role_id')<div class="error">{{ $message }}</div>@enderror</div>
      <div class="field"><label for="password">{{ $user->exists ? 'New password' : 'Password' }} @unless ($user->exists)<span class="req">*</span>@endunless</label><input class="input @error('password') is-invalid @enderror" id="password" type="password" name="password" autocomplete="new-password" @required(! $user->exists)>
        <div class="help">{{ $user->exists ? 'Leave blank to keep the current password. ' : '' }}At least 8 characters with upper & lower case and a number.</div>@error('password')<div class="error">{{ $message }}</div>@enderror</div>
      <div class="field"><label for="password_confirmation">Confirm password</label><input class="input" id="password_confirmation" type="password" name="password_confirmation" autocomplete="new-password"></div>
      <div class="full">@include('admin.partials.status-toggle', ['name' => 'is_active', 'label' => 'Account active', 'help' => 'Disabled accounts cannot sign in.', 'checked' => old('is_active', $user->is_active ?? true)])</div>
    </div></div>
    <div class="card-foot"><a class="btn btn-secondary" href="{{ route('admin.users.index') }}">Cancel</a><button class="btn btn-primary" type="submit">{{ $user->exists ? 'Save account' : 'Create account' }}</button></div>
  </form>
  @if ($user->exists)
    <div class="card sticky">
      <div class="card-head"><h3>Recent activity</h3></div>
      @if ($activity->isEmpty())<div class="card-body muted">No activity yet.</div>@else
      <ul class="feed">@foreach ($activity as $log)<li><div class="f-text">{{ $log->description }}<time>{{ $log->created_at->diffForHumans() }}</time></div></li>@endforeach</ul>@endif
      <div class="card-foot" style="justify-content:space-between"><span class="muted">Last sign-in {{ $user->last_login_at?->diffForHumans() ?? 'never' }}</span>@can('activity.view')<a class="link" href="{{ route('admin.activity.index', ['user' => $user->id]) }}">All →</a>@endcan</div>
    </div>
  @endif
</div>
@endsection
