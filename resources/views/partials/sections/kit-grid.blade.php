<!-- YOUR TEAM YOUR KIT -->
@php($head = config('wellsports.sections.kit'))
<section id="kit">
  <div class="wrap">
    <div class="sec-head rv">
      <div>
        <div class="eyebrow">{{ $head['eyebrow'] }}</div>
        <h2 class="disp">{!! nl2br(e($head['title'])) !!}</h2>
      </div>
      <p>{{ $head['intro'] }}</p>
      <span></span>
    </div>
    <div class="kitgrid">
      @foreach (config('wellsports.kit_cards') as $card)
        <a class="kcard rv" href="{{ site_link($card['href'] ?? '#enquiry') }}">
          <div class="im">
            <span class="n">{{ $card['number'] ?? str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
            @if (!empty($card['image']))
              <img class="kcard-img" src="{{ media_url($card['image']) }}" alt="{{ $card['title'] }}" loading="lazy" decoding="async">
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

<div class="strip disp">{{ $head['strip'] }}</div>
