<!-- YOUR TEAM YOUR KIT -->
@php($section = config('wellsports.sections.kit'))
<section id="kit">
  <div class="wrap">
    <div class="sec-head rv">
      <div>
        <div class="eyebrow">{{ $section['eyebrow'] }}</div>
        <h2 class="disp">{{ $section['title'] }}</h2>
      </div>
      <p>{{ $section['intro'] }}</p>
      <span></span>
    </div>
    <div class="kitgrid">
      @foreach (config('wellsports.kit_cards') as $card)
        <a class="kcard rv" id="sector-{{ Str::slug($card['title']) }}" href="{{ site_link(($card['href'] ?? null) ?: '#enquiry') }}">
          <div class="im">
            <span class="n">{{ $card['number'] }}</span>
            @if (!empty($card['image']))
              <img
                class="kcard-img"
                src="{{ media_url($card['image']) }}"
                alt="{{ $card['image_alt'] ?? $card['title'] }}"
                loading="lazy"
                decoding="async"
              >
            @else
              <div class="ph"><span class="tag">{{ $card['tag'] ?? '' }}</span></div>
            @endif
          </div>
          <h3 class="disp">{{ $card['title'] }}</h3>
          <p>{{ $card['description'] }}</p>
          <ul>
            @foreach ($card['bullets'] ?? [] as $bullet)
              <li>{{ $bullet }}</li>
            @endforeach
          </ul>
          <span class="arrow-link">{{ $card['link_label'] }}</span>
        </a>
      @endforeach
    </div>
  </div>
</section>

@if (filled($section['strip'] ?? null))
  <div class="strip disp">{{ $section['strip'] }}</div>
@endif
