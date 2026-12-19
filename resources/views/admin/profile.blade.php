@extends('admin.layouts.app')
@section('title', 'My profile')

@section('content')
<div class="page-head"><div class="flex"><span class="avatar lg">{{ $user->initials() }}</span><div><h1>{{ $user->name }}</h1><p>{{ $user->role?->name }} · last sign-in {{ $user->last_login_at?->diffForHumans() ?? 'now' }}</p></div></div></div>
<div class="grid g-2" style="max-width:1100px">
  <form class="card" method="POST" action="{{ route('admin.profile.update') }}">
    @csrf @method('PUT')
    <div class="card-head"><h3>Profile</h3></div>
    <div class="card-body">
      <div class="field"><label for="name">Name</label><input class="input @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name', $user->name) }}" required></div>
      <div class="field mt-2"><label for="email">Email</label><input class="input @error('email') is-invalid @enderror" id="email" type="email" name="email" value="{{ old('email', $user->email) }}" required>@error('email')<div class="error">{{ $message }}</div>@enderror</div>
      <div class="field mt-2"><label for="job_title">Job title</label><input class="input" id="job_title" name="job_title" value="{{ old('job_title', $user->job_title) }}"></div>
    </div>
    <div class="card-foot"><button class="btn btn-primary" type="submit">Save profile</button></div>
  </form>
  <form class="card" method="POST" action="{{ route('admin.profile.password') }}">
    @csrf @method('PUT')
    <div class="card-head"><h3>Change password</h3></div>
    <div class="card-body">
      <div class="field"><label for="current_password">Current password</label><input class="input @error('current_password') is-invalid @enderror" id="current_password" type="password" name="current_password" required autocomplete="current-password">@error('current_password')<div class="error">{{ $message }}</div>@enderror</div>
      <div class="field mt-2"><label for="password">New password</label><input class="input @error('password') is-invalid @enderror" id="password" type="password" name="password" required autocomplete="new-password"><div class="help">At least 8 characters, upper & lower case and a number.</div>@error('password')<div class="error">{{ $message }}</div>@enderror</div>
      <div class="field mt-2"><label for="password_confirmation">Confirm new password</label><input class="input" id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password"></div>
    </div>
    <div class="card-foot"><button class="btn btn-primary" type="submit">Update password</button></div>
  </form>
</div>
@endsection
