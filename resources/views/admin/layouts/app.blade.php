<!DOCTYPE html>
<html lang="en-GB">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <meta name="robots" content="noindex, nofollow">
  <title>@yield('title', 'Dashboard') · {{ config('wellsports.brand.name') }} Admin</title>
  @if (config('wellsports.brand.favicon'))<link rel="icon" href="{{ media_url(config('wellsports.brand.favicon')) }}">@endif
  @vite(['resources/css/admin.css', 'resources/js/admin.js'])
</head>
<body>
@php
  $u = auth()->user();
  $unread = $u->can('inquiries.manage') ? \App\Models\Enquiry::unread()->count() : 0;
  $kitUnread = $u->can('inquiries.manage') ? \App\Models\Enquiry::unread()->whereIn('type', \App\Models\Enquiry::KIT_TYPES)->count() : 0;
  $nav = [
    'Overview' => [
      [null, 'admin.dashboard', 'admin.dashboard', 'Dashboard', 'dashboard'],
    ],
    'Sales' => [
      ['inquiries.manage', 'admin.inquiries.index', 'admin.inquiries.*', 'Inquiries & RFQs', 'inbox', $unread],
      ['customers.manage', 'admin.customers.index', 'admin.customers.*', 'Customers', 'building'],
    ],
    'Kit builder' => [
      ['inquiries.manage', 'admin.kit-requests.index', 'admin.kit-requests.*', 'Kit requests', 'inbox', $kitUnread],
      ['kit_builder.manage', 'admin.kit-builder.options.index', 'admin.kit-builder.options.*', 'Kit options', 'grid'],
      ['kit_builder.manage', 'admin.kit-builder.groups.index', 'admin.kit-builder.groups.*', 'Kit groups', 'layers'],
      ['kit_builder.manage', 'admin.kit-builder.settings.edit', 'admin.kit-builder.settings.*', 'Builder settings', 'settings'],
    ],
    'Catalogue' => [
      ['products.manage', 'admin.products.index', 'admin.products.*', 'Products', 'box'],
      ['categories.manage', 'admin.categories.index', 'admin.categories.*', 'Categories', 'folder'],
      ['categories.manage', 'admin.sports.index', 'admin.sports.*', 'Sports', 'trophy'],
      ['media.manage', 'admin.media.index', 'admin.media.*', 'Product images', 'image'],
    ],
    'Website' => [
      ['content.manage', 'admin.banners.index', 'admin.banners.*', 'Hero banners', 'flag'],
      ['content.manage', 'admin.sections.index', 'admin.sections.*', 'Homepage sections', 'layers'],
      ['content.manage', 'admin.pages.index', 'admin.pages.*', 'Pages', 'file'],
      ['content.manage', 'admin.posts.index', 'admin.posts.*', 'Blog', 'pen'],
      ['content.manage', 'admin.faqs.index', 'admin.faqs.*', 'FAQs', 'help'],
      ['seo.manage', 'admin.seo.index', ['admin.seo.*', 'admin.redirects.*'], 'SEO', 'globe'],
    ],
    'Administration' => [
      ['users.manage', 'admin.users.index', 'admin.users.*', 'Staff accounts', 'users'],
      ['roles.manage', 'admin.roles.index', 'admin.roles.*', 'Roles & permissions', 'key'],
      ['activity.view', 'admin.activity.index', 'admin.activity.*', 'Activity log', 'activity'],
      ['settings.manage', 'admin.settings.edit', 'admin.settings.*', 'Settings', 'settings'],
    ],
  ];
@endphp
<div class="app">
  <aside class="sidebar" aria-label="Admin navigation">
    <a class="brand" href="{{ route('admin.dashboard') }}">
      <img src="{{ media_url(config('wellsports.brand.logo_white')) }}" alt="{{ config('wellsports.brand.name') }}">
      <span class="tag">Admin</span>
    </a>
    <nav class="side-nav">
      @foreach ($nav as $group => $items)
        @php($visible = collect($items)->filter(fn ($i) => $i[0] === null || $u->can($i[0])))
        @continue($visible->isEmpty())
        <h6>{{ $group }}</h6>
        @foreach ($visible as $item)
          <a href="{{ route($item[1]) }}" class="{{ request()->routeIs(...(array) $item[2]) ? 'active' : '' }}">
            <x-admin.icon :name="$item[4]" />
            <span>{{ $item[3] }}</span>
            @if (!empty($item[5]))<span class="count">{{ $item[5] }}</span>@endif
          </a>
        @endforeach
      @endforeach
    </nav>
    <div class="side-foot">
      <a href="{{ route('home') }}" target="_blank" rel="noopener"><x-admin.icon name="external" size="sm" /> View website</a>
    </div>
  </aside>
  <div class="side-backdrop"></div>

  <div class="main">
    <header class="topbar">
      <button class="menu-btn" type="button" data-menu-toggle aria-label="Open menu"><x-admin.icon name="menu" /></button>
      <form class="global-search" action="{{ route('admin.search') }}" method="GET" role="search">
        <x-admin.icon name="search" size="sm" />
        <input id="global-search" type="search" name="q" value="{{ request()->routeIs('admin.search') ? request('q') : '' }}" placeholder="Search products, inquiries, customers…" autocomplete="off" aria-label="Search the admin">
        <kbd>⌘K</kbd>
      </form>
      <div class="top-actions">
        @can('inquiries.manage')
          <a class="icon-btn" href="{{ route('admin.inquiries.index', ['unread' => 1]) }}" title="{{ $unread }} unread inquiries" aria-label="{{ $unread }} unread inquiries">
            <x-admin.icon name="bell" />@if ($unread)<span class="dot"></span>@endif
          </a>
        @endcan
        <a class="icon-btn" href="{{ route('home') }}" target="_blank" rel="noopener" title="View website" aria-label="View website"><x-admin.icon name="external" /></a>
        <div class="user-menu">
          <button class="user-btn" type="button" data-dropdown="#user-dd" aria-haspopup="true" aria-expanded="false">
            <span class="avatar">{{ $u->initials() }}</span>
            <span class="who"><b>{{ $u->name }}</b><small>{{ $u->role?->name }}</small></span>
            <x-admin.icon name="chevron-down" size="sm" />
          </button>
          <div class="dropdown" id="user-dd">
            <a href="{{ route('admin.profile.edit') }}"><x-admin.icon name="user" size="sm" /> My profile</a>
            @can('settings.manage')<a href="{{ route('admin.settings.edit') }}"><x-admin.icon name="settings" size="sm" /> Settings</a>@endcan
            <hr>
            <form method="POST" action="{{ route('admin.logout') }}">@csrf<button type="submit" class="danger"><x-admin.icon name="logout" size="sm" /> Sign out</button></form>
          </div>
        </div>
      </div>
    </header>

    <main class="content">
      @if ($errors->any() && ! View::hasSection('hide-error-summary'))
        <div class="alert error" role="alert">
          <x-admin.icon name="alert" />
          <div><b>Please fix the highlighted fields.</b>
            @if ($errors->count() <= 6)<ul>@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>@endif
          </div>
        </div>
      @endif
      @yield('content')
    </main>
  </div>
</div>

@if (session('success'))<span hidden data-flash="{{ session('success') }}" data-type="success"></span>@endif
@if (session('error'))<span hidden data-flash="{{ session('error') }}" data-type="error"></span>@endif

<div class="modal-back" id="confirm-modal" role="dialog" aria-modal="true" aria-labelledby="confirm-title">
  <div class="modal">
    <div class="m-ico"><x-admin.icon name="alert" /></div>
    <h3 id="confirm-title" data-confirm-title>Are you sure?</h3>
    <p data-confirm-message>This action cannot be undone.</p>
    <div class="m-acts">
      <button type="button" class="btn btn-secondary" data-confirm-cancel>Cancel</button>
      <button type="button" class="btn btn-danger-solid" data-confirm-ok>Delete</button>
    </div>
  </div>
</div>
@stack('scripts')
</body>
</html>
