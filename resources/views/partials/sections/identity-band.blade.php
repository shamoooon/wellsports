<!-- BAND -->
@php($band = config('wellsports.identity_band'))
<section class="band">
  <div class="wrap">
    <div class="kit">
      @if (!empty($band['image']))
        <img class="band-img" src="{{ media_url($band['image']) }}" alt="{{ implode(' ', $band['title_lines']) }}" loading="lazy" decoding="async">
      @else
        <div class="ph l" style="position:absolute;inset:0">
          <span class="tag">{{ $band['photo_tag'] }}</span>
        </div>
      @endif
    </div>
    <div class="rv">
      <div class="eyebrow">{{ $band['eyebrow'] }}</div>
      <h2 class="disp">{!! collect($band['title_lines'])->map(fn ($l) => e($l))->implode('<br>') !!}</h2>
      <p style="color:var(--ink-2);max-width:480px">{{ $band['description'] }}</p>
      <ul class="checks">
        @foreach ($band['checks'] as $check)
          <li><svg viewBox="0 0 16 16"><use href="#tick"/></svg>{{ $check }}</li>
        @endforeach
      </ul>
      <a class="btn" href="{{ site_link($band['cta_href']) }}">{{ $band['cta_label'] }} <svg><use href="#arr"/></svg></a>
    </div>
  </div>
</section>
