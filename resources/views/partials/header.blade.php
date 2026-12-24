@php
  $sectorAnchors = collect(config('wellsports.kit_cards', []))
      ->pluck('title')->filter()->map(fn ($title) => '#sector-'.Str::slug($title));
@endphp
<header class="site">
  <div class="wrap">
    <a class="logo" href="{{ route('home') }}">
      <img src="{{ asset('images/well-sports-logo.png') }}" alt="{{ config('wellsports.brand.name') }}">
    </a>
    <nav class="main" id="site-navigation" aria-label="Primary navigation">
      <a class="item {{ request()->routeIs('home') ? 'on' : '' }}" href="{{ route('home') }}">
        <div class="t">Overview</div>
      </a>
      <div class="item collection-menu {{ request()->routeIs('collection', 'sports.show', 'products.*', 'categories.show') ? 'on' : '' }}">
        <a class="t" href="{{ route('collection') }}">Collection</a>
        <details class="collection-options" data-nav-disclosure>
          <summary aria-label="Browse Collection by sport"><i aria-hidden="true"></i></summary>
          <div class="drop">
            @foreach ($navSports as $sport)
              <a href="{{ route('sports.show', $sport) }}" @if (request()->routeIs('sports.show') && request()->route('sport')->is($sport)) aria-current="page" @endif>{{ $sport->name }}</a>
            @endforeach
            <a href="{{ route('products.index') }}#catalogue-categories">All categories</a>
          </div>
        </details>
      </div>
      <div class="item {{ request()->routeIs('how-we-work', 'inside-well-sports') ? 'on' : '' }}">
        <a class="t" href="{{ route('how-we-work') }}">Our Story <i></i></a>
        <div class="drop">
          @foreach (config('wellsports.nav.about') as $link)
            <a href="{{ site_link($link['href']) }}">{{ $link['label'] }}</a>
          @endforeach
        </div>
      </div>
      <div class="item {{ request()->routeIs('request-a-sample', 'size-guide') ? 'on' : '' }}">
        <a class="t" href="{{ route('request-a-sample') }}">Let's Connect <i></i></a>
        <div class="drop">
          @foreach (config('wellsports.nav.contact') as $link)
            <a href="{{ site_link($link['href']) }}">{{ $link['label'] }}</a>
          @endforeach
        </div>
      </div>
      <details class="who" data-nav-disclosure>
        <summary class="t">Who we serve <i></i></summary>
        <div class="drop">
          @foreach (config('wellsports.nav.who_we_serve') as $link)
            @php
              $href = $link['href'];
              $sector = '#sector-'.Str::slug($link['label']);
              if ($href === '#kit' && $sectorAnchors->contains($sector)) {
                  $href = $sector;
              } elseif (Str::startsWith($href, '#sector-') && ! $sectorAnchors->contains($href)) {
                  $href = '#kit';
              }
            @endphp
            <a href="{{ site_link($href) }}">{{ $link['label'] }}</a>
          @endforeach
        </div>
      </details>
      <a class="mobile-quote" href="{{ site_link('#enquiry') }}">Request a quote</a>
    </nav>
    <div class="hdr-right">
      <details class="hdr-search" data-header-search>
        <summary aria-label="Search products"><svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="M16.5 16.5 21 21"/></svg></summary>
        <div class="hdr-search-panel">
          <form class="hdr-search-form" method="GET" action="{{ route('products.index') }}" role="search">
            <input type="search" name="q" aria-label="Search products" placeholder="Search products, e.g. soccer uniform" required>
            <button class="btn sm" type="submit">Search</button>
          </form>
        </div>
      </details>
      <a class="btn sm" href="{{ site_link('#enquiry') }}">Request a quote <svg><use href="#arr"/></svg></a>
      <button class="mobile-nav-toggle" type="button" aria-controls="site-navigation" aria-expanded="false">Menu</button>
    </div>
  </div>
</header>
