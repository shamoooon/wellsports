<!-- YOUR TEAM YOUR KIT -->
<section id="kit">
  <div class="wrap">
    <div class="sec-head rv">
      <div>
        <div class="eyebrow">02 / Who we serve</div>
        <h2 class="disp">Sectors we serve</h2>
      </div>
      <p>Whatever your level, we build kit that fits the way your team plays, travels and is seen.</p>
      <span></span>
    </div>
    <div class="kitgrid">
      @foreach (config('wellsports.kit_cards') as $card)
        <a class="kcard rv" href="{{ $card['href'] }}">
          <div class="im">
            <span class="n">{{ $card['number'] }}</span>
            @if (!empty($card['image']))
              <img
                class="kcard-img"
                src="{{ asset($card['image']) }}"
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
            @foreach ($card['bullets'] as $bullet)
              <li>{{ $bullet }}</li>
            @endforeach
          </ul>
          <span class="arrow-link">{{ $card['link_label'] }}</span>
        </a>
      @endforeach
    </div>
  </div>
</section>

<div class="strip disp">Built for the team. Ready for the game</div>
