<!-- HERO -->
<div class="hero">
  <div class="stage" id="stage">
    @foreach (config('wellsports.hero_slides') as $slide)
      <div class="slide {{ $loop->first ? 'act' : '' }}">
        @if (!empty($slide['image']))
          <img
            class="hero-bg"
            src="{{ asset($slide['image']) }}"
            alt="{{ $slide['image_alt'] ?? '' }}"
            loading="{{ $loop->first ? 'eager' : 'lazy' }}"
            decoding="async"
          >
        @endif
        <div class="copy">
          <div class="eyebrow nol"><span class="dot" aria-hidden="true"></span>{{ $slide['eyebrow'] }}</div>
          <h1 class="disp">
            @foreach ($slide['title_lines'] as $line)
              {{ $line }}<br>
            @endforeach
            <span>{{ $slide['title_accent'] }}</span>
          </h1>
          <p class="sub">{{ $slide['subtitle'] }}</p>
          <div class="hero-cta">
            <a class="btn" href="{{ $slide['primary_cta']['href'] }}">{{ $slide['primary_cta']['label'] }} <svg><use href="#arr"/></svg></a>
            <a class="arrow-link cl" href="{{ $slide['secondary_cta']['href'] }}">{{ $slide['secondary_cta']['label'] }}</a>
          </div>
        </div>
      </div>
    @endforeach

    <div class="hero-bottom">
      <div class="hero-tabs" id="hero-tabs" role="tablist" aria-label="Featured uniform sliders">
        @foreach (config('wellsports.hero_slides') as $slide)
          <button
            type="button"
            class="hero-tab {{ $loop->first ? 'act' : '' }}"
            data-slide="{{ $loop->index }}"
            role="tab"
            aria-selected="{{ $loop->first ? 'true' : 'false' }}"
          >
            <span class="tab-no">0{{ $loop->iteration }}</span>
            <span class="tab-copy">
              <strong>{{ $slide['tab_title'] }}</strong>
              <small>{{ $slide['tab_desc'] }}</small>
            </span>
          </button>
        @endforeach
      </div>

      <div class="ctrl">
        <span id="cnt">01 / 0{{ count(config('wellsports.hero_slides')) }}</span>
        <div class="bars" id="bars">
          @foreach (config('wellsports.hero_slides') as $slide)
            <button type="button" class="{{ $loop->first ? 'act' : '' }}" aria-label="Slide {{ $loop->iteration }}"></button>
          @endforeach
        </div>
      </div>
    </div>
  </div>
</div>
