{{-- Icon uploaded in Admin → Settings, otherwise the bundled Well Sports mark. --}}
@if (config('wellsports.brand.favicon'))
  <link rel="icon" href="{{ media_url(config('wellsports.brand.favicon')) }}">
@else
  <link rel="icon" type="image/png" sizes="96x96" href="{{ asset('images/favicon-96.png') }}">
  <link rel="icon" type="image/png" sizes="192x192" href="{{ asset('images/favicon-192.png') }}">
@endif
<link rel="apple-touch-icon" href="{{ asset('images/apple-touch-icon.png') }}">
