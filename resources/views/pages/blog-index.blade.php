@extends('layouts.app')

@section('content')
  @include('partials.page-head', ['crumbs' => ['News & insights' => null], 'eyebrow' => 'From the team', 'title' => 'News & insights', 'intro' => 'Teamwear guides, kit launches and news from '.config('wellsports.brand.name').'.'])

  <section>
    <div class="wrap">
      @if ($posts->isEmpty())
        <div class="empty-state"><h3 class="disp">No articles yet</h3><p>Check back soon.</p></div>
      @else
        <div class="posts">
          @foreach ($posts as $post)
            <a class="post-card rv" href="{{ $post->url }}">
              <div class="pc-img">
                @if ($post->cover_url)<img src="{{ $post->cover_url }}" alt="{{ $post->cover_alt ?: $post->title }}" loading="lazy">@else<div class="ph" style="position:absolute;inset:0"></div>@endif
              </div>
              <div class="pc-body">
                <span class="pc-meta">{{ optional($post->published_at ?? $post->created_at)->format('j M Y') }} · {{ $post->readingMinutes() }} min read</span>
                <h3 class="disp">{{ $post->title }}</h3>
                @if ($post->excerpt)<p>{{ $post->excerpt }}</p>@endif
                <span class="arrow-link">Read article →</span>
              </div>
            </a>
          @endforeach
        </div>
        {{ $posts->links() }}
      @endif
    </div>
  </section>
@endsection
