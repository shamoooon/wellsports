<header class="site">
  <div class="wrap">
    <a class="logo" href="{{ route('home') }}">
      <img src="{{ media_url(config('wellsports.brand.logo')) }}" alt="{{ config('wellsports.brand.name') }}">
    </a>
    <nav class="main" aria-label="Primary navigation">
      <a class="item {{ request()->routeIs('home') ? 'on' : '' }}" href="{{ route('home') }}">
        <div class="t">Overview</div>
      </a>
      <div class="item {{ request()->routeIs('products.*', 'categories.*', 'sports.*') ? 'on' : '' }}">
        <div class="t">Collection <i></i></div>
        <div class="drop">
          @forelse ($navSports as $navSport)
            <a href="{{ $navSport->url }}">{{ $navSport->name }}</a>
          @empty
            @foreach (config('wellsports.nav.products') as $link)
              @continue($link['label'] === 'All categories')
              <a href="{{ site_link($link['href']) }}">{{ $link['label'] }}</a>
            @endforeach
          @endforelse
          <a href="{{ route('products.index') }}">All categories</a>
        </div>
      </div>
      @if (config('wellsports.kit_builder.enabled', true))
        <a class="item {{ request()->routeIs('kit-builder') ? 'on' : '' }}" href="{{ route('kit-builder') }}">
          <div class="t">{{ config('wellsports.kit_builder.nav_label', 'Design Your Kit') }}</div>
        </a>
      @endif
      <div class="item {{ request()->routeIs('blog.*') ? 'on' : '' }}">
        <div class="t">Our Story <i></i></div>
        <div class="drop">
          @foreach (config('wellsports.nav.about') as $link)
            <a href="{{ site_link($link['href']) }}">{{ $link['label'] }}</a>
          @endforeach
          @if ($navHasBlog)
            <a href="{{ route('blog.index') }}">News &amp; insights</a>
          @endif
        </div>
      </div>
      <div class="item {{ request()->routeIs('faq', 'pages.*') ? 'on' : '' }}">
        <div class="t">Let's Connect <i></i></div>
        <div class="drop">
          @foreach (config('wellsports.nav.contact') as $link)
            <a href="{{ $link['label'] === 'Size guide' && ($sizeGuideUrl = \App\Models\Page::urlFor('size-guide')) ? $sizeGuideUrl : site_link($link['href']) }}">{{ $link['label'] }}</a>
          @endforeach
          @if ($navHasFaq)
            <a href="{{ route('faq') }}">FAQs</a>
          @endif
        </div>
      </div>
    </nav>
    <div class="hdr-right">
      <div class="who">
        Who we serve <i></i>
        <div class="drop">
          @foreach (config('wellsports.nav.who_we_serve') as $link)
            <a href="{{ site_link($link['href']) }}">{{ $link['label'] }}</a>
          @endforeach
        </div>
      </div>
      <a class="btn sm" href="{{ site_link('#enquiry') }}">Request a quote <svg><use href="#arr"/></svg></a>
    </div>
  </div>
</header>
