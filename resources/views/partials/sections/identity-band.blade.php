<!-- BAND -->
@php($band = config('wellsports.identity_band'))
<section class="band">
  <div class="wrap">
    <div class="kit">
      @if (!empty($band['image']))
        <img
          class="band-img"
          src="{{ asset($band['image']) }}"
          alt="{{ $band['image_alt'] ?? 'Well Sports team uniforms' }}"
          loading="lazy"
          decoding="async"
        >
      @else
        <div class="ph l" style="position:absolute;inset:0">
          <span class="tag">{{ $band['photo_tag'] ?? '' }}</span>
        </div>
      @endif
    </div>
    <div class="rv">
      <div class="eyebrow">{{ $band['eyebrow'] }}</div>
      <h2 class="disp">{{ $band['title_lines'][0] }}<br>{{ $band['title_lines'][1] }}</h2>
      <p style="color:var(--ink-2);max-width:480px">{{ $band['description'] }}</p>
      <ul class="checks">
        @foreach ($band['checks'] as $check)
          <li><svg viewBox="0 0 16 16"><use href="#tick"/></svg>{{ $check }}</li>
        @endforeach
      </ul>
      <a class="btn" href="{{ $band['cta_href'] }}">{{ $band['cta_label'] }} <svg><use href="#arr"/></svg></a>
    </div>
  </div>
</section>
