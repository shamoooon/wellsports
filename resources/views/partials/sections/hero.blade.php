<!-- HERO -->
<div class="hero">
  <div class="stage" id="stage">
    @foreach (config('wellsports.hero_slides') as $slide)
      <div class="slide {{ $loop->first ? 'act' : '' }}">
        <div class="copy">
          <div class="eyebrow">{{ $slide['eyebrow'] }}</div>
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
        <div class="photo">
          @if (!empty($slide['image']))
            <img
              class="hero-banner"
              src="{{ asset($slide['image']) }}"
              alt="{{ $slide['image_alt'] ?? '' }}"
              loading="{{ $loop->first ? 'eager' : 'lazy' }}"
              decoding="async"
            >
          @else
            <div class="ph">
              <i class="stp s1"></i><i class="stp s2"></i><i class="stp s3"></i>
              <span class="tag">{{ $slide['photo_tag'] ?? '' }}</span>
            </div>
          @endif
        </div>
      </div>
    @endforeach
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
