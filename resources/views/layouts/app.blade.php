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
  @if (config('wellsports.brand.favicon'))<link rel="icon" href="{{ media_url(config('wellsports.brand.favicon')) }}">@endif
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
        'email' => config('wellsports.brand.email'),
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

  <a class="wa" href="{{ config('wellsports.brand.whatsapp_href') }}" aria-label="WhatsApp" target="_blank" rel="noopener noreferrer">
    <svg viewBox="0 0 24 24"><path d="M12 2a10 10 0 00-8.6 15L2 22l5.1-1.3A10 10 0 1012 2zm5.2 13.9c-.2.6-1.3 1.2-1.8 1.2-.5.1-1 .2-3.3-.7-2.8-1.2-4.600-4-4.700-4.200-.1-.2-1.100-1.500-1.100-2.800s.7-2 1-2.300c.2-.3.500-.3.700-.3h.5c.2 0 .4 0 .6.500l.8 2c.1.200.1.300 0 .5l-.3.400-.4.400c-.1.100-.3.300-.1.600.2.300.8 1.300 1.700 2.100 1.100 1 2.100 1.300 2.400 1.400.3.100.4.100.6-.1l.8-1c.2-.2.400-.2.600-.1l2 1c.2.100.4.200.5.300.1.200.1.800-.1 1.400z"/></svg>
  </a>
</body>
</html>
