<!DOCTYPE html>
<html lang="en-GB">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  @php
    $seo = $seo ?? [];
    $metaTitle = $seo['title'] ?? config('wellsports.meta.title');
    $metaDescription = $seo['description'] ?? config('wellsports.meta.description');
    $canonical = $seo['canonical'] ?? url()->current();
    $robots = config('wellsports.seo.allow_indexing', true) ? ($seo['robots'] ?? 'index, follow') : 'noindex, nofollow';
    $ogImage = $seo['image'] ?? media_url(config('wellsports.seo.og_image'));
  @endphp
  <title>@yield('title', $metaTitle)</title>
  <meta name="description" content="@yield('description', $metaDescription)">
  <link rel="canonical" href="{{ $canonical }}">
  <meta name="robots" content="{{ $robots }}">
  <meta property="og:site_name" content="{{ config('wellsports.brand.name') }}">
  <meta property="og:type" content="{{ $seo['type'] ?? 'website' }}">
  <meta property="og:title" content="{{ $metaTitle }}">
  <meta property="og:description" content="{{ $metaDescription }}">
  <meta property="og:url" content="{{ $canonical }}">
  @if ($ogImage)<meta property="og:image" content="{{ $ogImage }}">@endif
  <meta name="twitter:card" content="summary_large_image">
  @if (config('wellsports.seo.google_verification'))<meta name="google-site-verification" content="{{ config('wellsports.seo.google_verification') }}">@endif
  @if (config('wellsports.seo.bing_verification'))<meta name="msvalidate.01" content="{{ config('wellsports.seo.bing_verification') }}">@endif
  @include('partials.favicon')
  @if (!empty($seo['schema']))<script type="application/ld+json">{!! str_replace('</', '<\/', $seo['schema']) !!}</script>@endif
  @if (config('wellsports.seo.organization_schema', true) && request()->routeIs('home'))
    @php
      $organizationSchema = json_encode(array_filter([
        '@context' => 'https://schema.org',
        '@type' => 'Organization',
        'name' => config('wellsports.brand.name'),
        'legalName' => config('wellsports.brand.legal_entity'),
        'url' => url('/'),
        'logo' => media_url(config('wellsports.brand.logo')),
        'email' => config('wellsports.brand.business_email'),
        'telephone' => config('wellsports.brand.phone'),
        'sameAs' => array_values(array_filter((array) config('wellsports.social'))) ?: null,
      ]), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG);
    @endphp
    <script type="application/ld+json">{!! $organizationSchema !!}</script>
  @endif
  @vite(['resources/css/wellsports.css', 'resources/js/wellsports.js'])
  @stack('head')
</head>
<body>
  @include('partials.svg-sprite')
  @include('partials.topbar')
  @include('partials.header')

  <main>
    @yield('content')
  </main>

  @include('partials.footer')

  <details class="wa-chat" data-wa-chat>
    <summary class="wa" aria-label="WhatsApp"><svg><use href="#whatsapp"/></svg></summary>
    <div class="wa-panel">
      <div class="wa-top">
        <span class="wa-tag"><i aria-hidden="true"></i> WhatsApp</span>
        <button type="button" class="wa-close" data-wa-close aria-label="Close WhatsApp chat">×</button>
      </div>
      <strong class="wa-title">Chat with {{ config('wellsports.brand.name') }}</strong>
      <p class="wa-copy">Tell us how many you need, the sizes and your date, or just ask about a design. We’ll work out the price from there.</p>
      <a class="wa-cta" href="{{ config('wellsports.brand.whatsapp_href') }}" target="_blank" rel="noopener noreferrer">
        Open WhatsApp
      </a>
    </div>
  </details>
</body>
</html>
