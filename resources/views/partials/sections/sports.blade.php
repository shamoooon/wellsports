<!-- FIND YOUR SPORT -->
@php($head = config('wellsports.sections.sports', ['eyebrow' => '01 / Find your sport', 'title' => "Sports\nwe kit out", 'intro' => 'Custom kits engineered for your sport.', 'cta_label' => 'View collection', 'cta_href' => '/collection']))
<section id="sports">
  <div class="wrap">
    <div class="sec-head rv">
      <div>
        <div class="eyebrow">{{ $head['eyebrow'] }}</div>
        <h2 class="disp">{!! nl2br(e($head['title'])) !!}</h2>
      </div>
      <p>{{ $head['intro'] }}</p>
      @if (!empty($head['cta_label']))
        <a class="btn sm" href="{{ site_link($head['cta_href'] ?: route('products.index')) }}">{{ $head['cta_label'] }} <svg><use href="#arr"/></svg></a>
      @else
        <span></span>
      @endif
    </div>
    <div class="sports">
      @foreach ($sports as $sport)
        <a class="sport rv" href="{{ site_link($sport->url ?? $sport->href) }}">
          <div class="ph">
            @if (!empty($sport->image_path))
              <img
                class="sport-img"
                src="{{ $sport->image_url ?? asset($sport->image_path) }}"
                alt="{{ $sport->image_alt ?? $sport->name }}"
                loading="lazy"
                decoding="async"
              >
            @endif
          </div>
          <div class="lbl">
            <h3 class="disp">{{ $sport->name }}</h3>
            <span class="go"><svg><use href="#arr2"/></svg></span>
          </div>
          <i class="bl"></i>
        </a>
      @endforeach
    </div>
  </div>
</section>
