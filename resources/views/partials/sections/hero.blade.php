<!-- HERO -->
@if ($slides)
<div @class(['hero', 'hero-single' => count($slides) === 1, 'hero-many' => count($slides) > 4])>
  <div class="stage" id="stage">
    @foreach ($slides as $slide)
      <div class="slide {{ $loop->first ? 'act' : '' }}">
        @if (!empty($slide['image']))
          <img
            class="hero-bg"
            src="{{ media_url($slide['image']) }}"
            alt="{{ $slide['image_alt'] ?? '' }}"
            loading="{{ $loop->first ? 'eager' : 'lazy' }}"
            decoding="async"
          >
        @endif
        <div class="copy">
          @if (filled($slide['eyebrow'] ?? null))
            <div class="eyebrow nol"><span class="dot" aria-hidden="true"></span>{{ $slide['eyebrow'] }}</div>
          @endif
          <h1 class="disp">
            @foreach ($slide['title_lines'] as $line)
              {{ $line }}<br>
            @endforeach
            @if (filled($slide['title_accent'] ?? null))<span>{{ $slide['title_accent'] }}</span>@endif
          </h1>
          @if (filled($slide['subtitle'] ?? null))<p class="sub">{{ $slide['subtitle'] }}</p>@endif
          @if (!empty($slide['primary_cta']) || !empty($slide['secondary_cta']))
            <div class="hero-cta">
              @if (!empty($slide['primary_cta']))
                <a class="btn" href="{{ site_link($slide['primary_cta']['href']) }}">{{ $slide['primary_cta']['label'] }} <svg><use href="#arr"/></svg></a>
              @endif
              @if (!empty($slide['secondary_cta']))
                <a class="arrow-link cl" href="{{ site_link($slide['secondary_cta']['href']) }}">{{ $slide['secondary_cta']['label'] }}</a>
              @endif
            </div>
          @endif
        </div>
      </div>
    @endforeach

    @if (count($slides) > 1)
    <div class="hero-bottom">
      <div class="hero-tabs" id="hero-tabs" role="tablist" aria-label="Featured uniform sliders">
        @foreach ($slides as $slide)
          <button
            type="button"
            class="hero-tab {{ $loop->first ? 'act' : '' }}"
            data-slide="{{ $loop->index }}"
            role="tab"
            aria-selected="{{ $loop->first ? 'true' : 'false' }}"
          >
            <span class="tab-no">{{ sprintf('%02d', $loop->iteration) }}</span>
            <span class="tab-copy">
              <strong>{{ $slide['tab_title'] ?? $slide['title_lines'][0] ?? $slide['title_accent'] ?? 'Slide '.$loop->iteration }}</strong>
              @if (filled($slide['tab_desc'] ?? null))<small>{{ $slide['tab_desc'] }}</small>@endif
            </span>
          </button>
        @endforeach
      </div>

      <div class="ctrl">
        <span id="cnt">{{ sprintf('01 / %02d', count($slides)) }}</span>
        <div class="bars" id="bars">
          @foreach ($slides as $slide)
            <button type="button" class="{{ $loop->first ? 'act' : '' }}" aria-label="Slide {{ $loop->iteration }}"></button>
          @endforeach
        </div>
      </div>
    </div>
    @endif
  </div>
</div>
@endif
