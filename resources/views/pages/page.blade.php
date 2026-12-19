@extends('layouts.app')

@section('content')
  @include('partials.page-head', ['crumbs' => [$page->title => null], 'eyebrow' => config('wellsports.brand.name'), 'title' => $page->title, 'intro' => $page->excerpt])

  <section class="article">
    <div class="wrap narrow">
      <div class="prose">{!! render_markdown($page->content) !!}</div>
      <div class="article-cta">
        <a class="btn" href="{{ site_link('#enquiry') }}">Request a quote <svg><use href="#arr"/></svg></a>
      </div>
    </div>
  </section>
@endsection
