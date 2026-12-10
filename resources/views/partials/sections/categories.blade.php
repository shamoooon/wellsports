<!-- CATEGORIES -->
@php($head = config('wellsports.sections.categories'))
<section class="uni" id="cats">
  <div class="wrap">
    <div class="sec-head rv">
      <div>
        <div class="eyebrow">{{ $head['eyebrow'] }}</div>
        <h2 class="disp">{!! nl2br(e($head['title']), false) !!}</h2>
      </div>
      <p>{{ $head['intro'] }}</p>
      @if (!empty($head['cta_label']))
        <a class="btn sm" href="{{ site_link($head['cta_href'] ?: route('products.index')) }}">{{ $head['cta_label'] }} <svg><use href="#arr"/></svg></a>
      @else
        <span></span>
      @endif
    </div>
    <div class="cats">
      @foreach ($categories as $cat)
        <a class="cat rv" href="{{ site_link($cat->href) }}">
          <div class="gm">
            <span class="cat-no">{{ $cat->number }}</span>
            @if ($cat->image_url)
              <img
                class="cat-img"
                src="{{ $cat->image_url }}"
                alt="{{ $cat->image_alt }}"
                loading="lazy"
                decoding="async"
              >
            @endif
          </div>
          <div class="cat-foot">
            <div>
              <h3 class="disp">{{ $cat->label }}</h3>
              @if ($cat->tag)<span class="cat-tag">{{ $cat->tag }}</span>@endif
            </div>
            <span class="cat-go" aria-hidden="true"><svg><use href="#arr2"/></svg></span>
          </div>
        </a>
      @endforeach
    </div>
  </div>
</section>
