@extends('layouts.app')

@push('head')
  @vite(['resources/css/kit-builder.css', 'resources/js/kit-builder.js'])
@endpush

@section('content')
@php
  $accent = preg_match('/^#[0-9a-f]{6}$/i', $kb['accent_color'] ?? '') ? $kb['accent_color'] : '#750505';
  $eco = preg_match('/^#[0-9a-f]{6}$/i', $kb['eco_color'] ?? '') ? $kb['eco_color'] : '#3d7a1c';
  $submitted = session('kit_submitted');
  // A sign-in link that leads nowhere is worse than none: show the notice once a real link is set.
  $notice = $kb['notice'] ?? [];
  $showNotice = ($notice['enabled'] ?? false) && ! (filled($notice['link_text'] ?? null) && in_array(trim($notice['link_url'] ?? ''), ['', '#'], true));
@endphp
<section class="kb" id="kit-builder" style="--kb-accent: {{ $accent }}; --kb-eco: {{ $eco }};" data-kit-builder data-mode="{{ $mode }}" data-currency="{{ $kb['currency'] ?? '£' }}">
  <div class="kb-hero">
    <div class="kb-wrap">
      <nav class="crumbs" aria-label="Breadcrumb">
        <a href="{{ route('home') }}">Home</a><span aria-hidden="true">/</span><span aria-current="page">{{ $kb['nav_label'] ?: 'Design Your Kit' }}</span>
      </nav>
      <div class="eyebrow">Your colours. Your crest.</div>
      <h1 class="disp">{{ $kb['page_title'] ?? 'Design your kit' }}</h1>
      @if (filled($kb['meta_description'] ?? null))<p class="kb-hero-intro">{{ $kb['meta_description'] }}</p>@endif
      @if ($tabs->count() > 1)
        <div class="kb-tabs" role="tablist" aria-label="How would you like to design your kit?">
          @foreach ($tabs as $key => $tab)
            <button type="button" role="tab" id="kb-tab-{{ $key }}" class="kb-tab {{ $mode === $key ? 'is-active' : '' }}" data-kb-tab="{{ $key }}" aria-selected="{{ $mode === $key ? 'true' : 'false' }}" aria-controls="kb-panel-{{ $key }}">
              {{ $tab['label'] }}
              @if (filled($tab['badge'] ?? null))<span class="kb-tab-badge">{{ $tab['badge'] }}</span>@endif
            </button>
          @endforeach
        </div>
      @endif
    </div>
  </div>
  <div class="kb-wrap">
    @if ($submitted)
      <div class="kb-success" role="status">
        <span class="kb-success-ico" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M5 12.5l4.2 4.2L19 7"/></svg></span>
        <div>
          <h2>Request received</h2>
          <p>{{ $submitted['message'] }}</p>
          <p class="kb-muted">Your reference: <b>{{ $submitted['reference'] }}</b></p>
        </div>
      </div>
    @endif

    @if ($showNotice)
      <div class="kb-notice" data-kb-notice hidden>
        <p>
          {{ $kb['notice']['text'] ?? '' }}
          @if (filled($kb['notice']['link_text'] ?? null))<a href="{{ site_link($kb['notice']['link_url'] ?? '#') }}">{{ $kb['notice']['link_text'] }}</a>@endif
          {{ $kb['notice']['suffix'] ?? '' }}
        </p>
        <button type="button" class="kb-notice-close" data-kb-notice-close aria-label="Dismiss">
          <svg viewBox="0 0 24 24"><path d="M6 6l12 12M18 6L6 18"/></svg>
        </button>
      </div>
    @endif

    @if ($errors->any() && old('mode'))
      <div class="kb-alert" role="alert">Please check the highlighted fields and try again.@if ($errors->has('mode')) {{ $errors->first('mode') }}@endif</div>
    @endif

    @if ($tabs->has('design'))
      @include('partials.kit-builder.design')
    @endif
    @if ($tabs->has('request'))
      @include('partials.kit-builder.request')
    @endif
    @if ($tabs->has('vote'))
      @include('partials.kit-builder.vote')
    @endif
  </div>
</section>
@endsection
