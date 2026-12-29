@extends('layouts.app')

@section('title', 'Our Story | Well Sports')
@section('description', 'How Well Sports began in 2017, and the craftsmanship behind our custom teamwear for UK teams.')

@php($story = config('wellsports.sections.story', []))

@section('content')
  <section class="col-hero">
    <div class="wrap">
      <div class="eyebrow nol">{{ ($story['eyebrow'] ?? null) ?: 'Since 2017' }}</div>
      <h1 class="disp">{!! filled($story['title'] ?? null) ? nl2br(e($story['title'])) : 'Our <span>Story</span>' !!}</h1>
    </div>
  </section>

  @if (filled($story['body'] ?? null))
    {{-- Text saved in Admin → Sections → Our Story replaces the default below. --}}
    <section class="our-story">
      <div class="wrap">
        <div class="os-text">{!! render_markdown($story['body']) !!}</div>
        @if (filled($story['image'] ?? null))
          <div class="os-photos"><img src="{{ media_url($story['image']) }}" alt="{{ config('wellsports.brand.name') }}"></div>
        @endif
      </div>
    </section>
  @else
    @include('partials.our-story')
  @endif

  <section class="col-cta">
    <div class="wrap">
      <div>
        <div class="eyebrow nol">Start your project</div>
        <h2 class="disp">Bring us<br>your ideas</h2>
      </div>
      <div class="col-cta-actions">
        <a class="btn" href="{{ route('request-a-sample') }}">Request a sample <svg><use href="#arr"/></svg></a>
        <a class="btn ghost" href="{{ route('how-we-work') }}">How we work</a>
      </div>
    </div>
  </section>
@endsection
