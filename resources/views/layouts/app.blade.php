<!DOCTYPE html>
<html lang="en-GB">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>@yield('title', config('wellsports.meta.title'))</title>
  <meta name="description" content="@yield('description', config('wellsports.meta.description'))">
  @vite(['resources/css/wellsports.css', 'resources/js/wellsports.js'])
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
