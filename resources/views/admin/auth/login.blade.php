<!DOCTYPE html>
<html lang="en-GB">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="robots" content="noindex, nofollow">
  <title>Sign in · {{ config('wellsports.brand.name') }} Admin</title>
  @include('partials.favicon')
  @vite(['resources/css/admin.css', 'resources/js/admin.js'])
</head>
<body>
  <div class="auth">
    <div class="auth-art">
      <img src="{{ media_url(config('wellsports.brand.logo_white')) }}" alt="{{ config('wellsports.brand.name') }}">
      <div>
        <h2>Run the whole<br>website from<br>one place</h2>
        <p>Products, inquiries, customers and content for {{ config('wellsports.brand.name') }}, all in one admin panel.</p>
      </div>
      <small style="color:rgba(255,255,255,.55)">{{ config('wellsports.brand.copyright') }}</small>
    </div>
    <div class="auth-form">
      <form class="auth-box" method="POST" action="{{ route('admin.login.store') }}" novalidate>
        @csrf
        <h1>Welcome back</h1>
        <p>Sign in to the {{ config('wellsports.brand.name') }} admin panel.</p>

        @if (session('status'))<div class="alert success">{{ session('status') }}</div>@endif
        @if ($errors->any())<div class="alert error" role="alert"><x-admin.icon name="alert" /><div>{{ $errors->first() }}</div></div>@endif

        <div class="field">
          <label for="email">Email address</label>
          <input class="input @error('email') is-invalid @enderror" id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username">
        </div>
        <div class="field">
          <label for="password">Password</label>
          <input class="input" id="password" type="password" name="password" required autocomplete="current-password">
        </div>
        <label class="check mt-2"><input type="checkbox" name="remember" value="1"> Keep me signed in</label>
        <button class="btn btn-primary" type="submit">Sign in <x-admin.icon name="arrow-right" size="sm" /></button>
        <p class="help mt-3" style="text-align:center"><a class="link" href="{{ route('home') }}">← Back to the website</a></p>
      </form>
    </div>
  </div>
</body>
</html>
