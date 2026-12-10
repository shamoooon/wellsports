@extends('layouts.app')

@section('content')
  @include('partials.page-head', [
    'crumbs' => ['News & insights' => route('blog.index'), $post->title => null],
    'eyebrow' => optional($post->published_at ?? $post->created_at)->format('j F Y').' · '.$post->readingMinutes().' min read',
    'title' => $post->title,
    'intro' => $post->excerpt,
  ])

  <section class="article">
    <div class="wrap narrow">
      @if ($post->cover_url)
        <img class="article-cover" src="{{ $post->cover_url }}" alt="{{ $post->cover_alt ?: $post->title }}">
      @endif
      <div class="prose">{!! render_markdown($post->content) !!}</div>
      <div class="article-cta">
        <a class="btn" href="{{ site_link('#enquiry') }}">Start your team kit <svg><use href="#arr"/></svg></a>
        <a class="arrow-link cl" href="{{ route('blog.index') }}">← All articles</a>
      </div>
    </div>
  </section>

  @if ($recent->isNotEmpty())
    <section class="uni">
      <div class="wrap">
        <div class="sec-head" style="grid-template-columns:1fr"><div><div class="eyebrow">Keep reading</div><h2 class="disp">More articles</h2></div></div>
        <div class="posts">
          @foreach ($recent as $item)
            <a class="post-card" href="{{ $item->url }}">
              <div class="pc-img">@if ($item->cover_url)<img src="{{ $item->cover_url }}" alt="{{ $item->cover_alt ?: $item->title }}" loading="lazy">@else<div class="ph" style="position:absolute;inset:0"></div>@endif</div>
              <div class="pc-body"><h3 class="disp">{{ $item->title }}</h3><span class="arrow-link">Read article →</span></div>
            </a>
          @endforeach
        </div>
      </div>
    </section>
  @endif
@endsection
