@extends('layouts.app')

@section('content')
  @php
    $crumbs = ['Products' => null];
    if ($activeCategory || $activeSport) {
        $crumbs = ['Products' => route('products.index')];
        if ($activeCategory?->parent) {
            $crumbs[$activeCategory->parent->name] = $activeCategory->parent->url;
        }
        $crumbs[$title] = null;
    }
    // The main category being browsed, directly or through one of its subcategories.
    $mainCategory = $activeCategory ? $categories->firstWhere('id', $activeCategory->parent_id ?? $activeCategory->id) : null;
  @endphp
  @include('partials.page-head', [
    'crumbs' => $crumbs,
    'eyebrow' => $eyebrow,
    'title' => $title,
    'intro' => $intro,
    'image' => $heroImage,
    'imageAlt' => $heroAlt ?? $title,
  ])

  <section class="catalog">
    <div class="wrap">
      <aside class="cat-side" aria-label="Filter products">
        <form class="cat-search" method="GET" action="{{ url()->current() }}" role="search">
          @if (request()->routeIs('products.index'))
            @foreach (['category', 'sport'] as $keep)
              @if (request($keep))<input type="hidden" name="{{ $keep }}" value="{{ request($keep) }}">@endif
            @endforeach
          @endif
          <label class="sr" for="cat-q">Search products</label>
          <input id="cat-q" type="search" name="q" value="{{ request('q') }}" placeholder="Search products…">
          <button class="btn sm" type="submit">Search</button>
        </form>

        <details class="cat-filters" open>
          <summary>Filter by category or sport</summary>
          <h4 id="catalogue-categories">Categories</h4>
          <ul class="side-list">
            <li><a class="{{ ! $activeCategory ? 'on' : '' }}" href="{{ route('products.index') }}">All products</a></li>
            @foreach ($categories as $category)
              <li><a class="{{ $activeCategory?->is($category) ? 'on' : '' }}" href="{{ $category->url }}">{{ $category->name }} <span>{{ $category->products_count }}</span></a>
                @if ($category->children->isNotEmpty())
                  <ul class="side-sub">
                    @foreach ($category->children as $sub)
                      <li><a class="{{ $activeCategory?->is($sub) ? 'on' : '' }}" href="{{ $sub->url }}">{{ $sub->name }} <span>{{ $sub->products_count }}</span></a></li>
                    @endforeach
                  </ul>
                @endif
              </li>
            @endforeach
          </ul>

          @if ($sports->isNotEmpty())
            <h4>Sports</h4>
            <ul class="side-list">
              @foreach ($sports as $sport)
                <li><a class="{{ $activeSport?->is($sport) ? 'on' : '' }}" href="{{ route('sports.show', $sport) }}">{{ $sport->name }}</a></li>
              @endforeach
            </ul>
          @endif

          <div class="side-cta">
            <strong class="disp">Need something custom?</strong>
            <p>Tell us your sport, colours and quantities and we come back with a quote.</p>
            <a class="btn sm" href="{{ site_link('#enquiry') }}">Request a quote <svg><use href="#arr"/></svg></a>
          </div>
        </details>
      </aside>

      <div class="cat-main">
        @if ($mainCategory && $mainCategory->children->isNotEmpty())
          <nav class="subcats" aria-label="{{ $mainCategory->name }} subcategories">
            <a class="{{ $activeCategory->is($mainCategory) ? 'on' : '' }}" href="{{ $mainCategory->url }}" @if ($activeCategory->is($mainCategory)) aria-current="page" @endif>All {{ $mainCategory->name }}</a>
            @foreach ($mainCategory->children as $sub)
              <a class="{{ $activeCategory->is($sub) ? 'on' : '' }}" href="{{ $sub->url }}" @if ($activeCategory->is($sub)) aria-current="page" @endif>@if ($sub->image_url)<img src="{{ $sub->image_url }}" alt="" loading="lazy">@endif{{ $sub->name }}</a>
            @endforeach
          </nav>
        @endif
        <div class="cat-bar">
          <span>{{ $products->total() }} {{ \Illuminate\Support\Str::plural('product', $products->total()) }}@if (request('q')) for “{{ request('q') }}”@endif</span>
          @if (request('q'))<a class="arrow-link cl" href="{{ url()->current() }}">Clear search</a>@endif
        </div>

        @if ($products->isEmpty())
          <div class="empty-state">
            <h3 class="disp">No products here yet</h3>
            <p>Everything we make is built to order — tell us what your team needs and we will quote it.</p>
            <a class="btn" href="{{ site_link('#enquiry') }}">Start your project <svg><use href="#arr"/></svg></a>
          </div>
        @else
          <div class="cats pgrid">
            @foreach ($products as $product)
              @include('partials.product-card', ['product' => $product])
            @endforeach
          </div>
          {{ $products->links() }}
        @endif
      </div>
    </div>
  </section>
@endsection
