{{-- Inner-page heading band. Expects: $crumbs (array label=>url|null), $eyebrow, $title, $intro?, $image?, $imageAlt? --}}
<div class="phead {{ !empty($image) ? 'has-img' : '' }}">
  <div class="wrap">
    <div class="phead-copy">
      <nav class="crumbs" aria-label="Breadcrumb">
        <a href="{{ route('home') }}">Home</a>
        @foreach ($crumbs ?? [] as $label => $url)
          <span aria-hidden="true">/</span>
          @if ($url)<a href="{{ $url }}">{{ $label }}</a>@else<span aria-current="page">{{ $label }}</span>@endif
        @endforeach
      </nav>
      @if (!empty($eyebrow))<div class="eyebrow">{{ $eyebrow }}</div>@endif
      <h1 class="disp">{{ $title }}</h1>
      @if (!empty($intro))<p>{{ $intro }}</p>@endif
    </div>
    @if (!empty($image))
      <div class="phead-img"><img src="{{ $image }}" alt="{{ $imageAlt ?? $title }}" decoding="async"></div>
    @endif
  </div>
</div>
