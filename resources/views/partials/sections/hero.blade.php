<!-- HERO -->
@php($slides = $slides ?? config('wellsports.hero_slides'))
<div class="hero">
  <div class="stage" id="stage">
    @foreach ($slides as $slide)
      <div class="slide {{ $loop->first ? 'act' : '' }}">
        <div class="copy">
          @if (!empty($slide['eyebrow']))<div class="eyebrow">{{ $slide['eyebrow'] }}</div>@endif
          <h1 class="disp">
            @foreach ($slide['title_lines'] as $line)
              {{ $line }}<br>
            @endforeach
            @if (!empty($slide['title_accent']))<span>{{ $slide['title_accent'] }}</span>@endif
          </h1>
          @if (!empty($slide['subtitle']))<p class="sub">{{ $slide['subtitle'] }}</p>@endif
          <div class="hero-cta">
            @if (!empty($slide['primary_cta']))
              <a class="btn" href="{{ site_link($slide['primary_cta']['href']) }}">{{ $slide['primary_cta']['label'] }} <svg><use href="#arr"/></svg></a>
            @endif
            @if (!empty($slide['secondary_cta']))
              <a class="arrow-link cl" href="{{ site_link($slide['secondary_cta']['href']) }}">{{ $slide['secondary_cta']['label'] }}</a>
            @endif
          </div>
        </div>
        <div class="photo">
          @if (!empty($slide['image']))
            <img
              class="hero-banner"
              src="{{ media_url($slide['image']) }}"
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
      <span id="cnt">01 / 0{{ count($slides) }}</span>
      <div class="bars" id="bars">
        @foreach ($slides as $slide)
          <button type="button" class="{{ $loop->first ? 'act' : '' }}" aria-label="Slide {{ $loop->iteration }}"></button>
        @endforeach
      </div>
    </div>
  </div>
</div>
