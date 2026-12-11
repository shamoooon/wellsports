<header class="site">
  <div class="wrap">
    <a class="logo" href="{{ route('home') }}">
      <img src="{{ asset('images/well-sports-logo.png') }}" alt="{{ config('wellsports.brand.name') }}">
    </a>
    <nav class="main" aria-label="Primary navigation">
      <a class="item {{ request()->routeIs('home') ? 'on' : '' }}" href="{{ route('home') }}">
        <div class="t">Overview</div>
      </a>
      <div class="item {{ request()->routeIs('collection') ? 'on' : '' }}">
        <a class="t" href="{{ route('collection') }}">Collection <i></i></a>
        <div class="drop">
          @foreach (config('wellsports.nav.products') as $link)
            <a href="{{ $link['href'] }}">{{ $link['label'] }}</a>
          @endforeach
        </div>
      </div>
      <div class="item {{ request()->routeIs('how-we-work', 'inside-well-sports') ? 'on' : '' }}">
        <a class="t" href="{{ route('how-we-work') }}">Our Story <i></i></a>
        <div class="drop">
          @foreach (config('wellsports.nav.about') as $link)
            <a href="{{ $link['href'] }}">{{ $link['label'] }}</a>
          @endforeach
        </div>
      </div>
      <div class="item {{ request()->routeIs('request-a-sample', 'size-guide') ? 'on' : '' }}">
        <a class="t" href="{{ route('request-a-sample') }}">Let's Connect <i></i></a>
        <div class="drop">
          @foreach (config('wellsports.nav.contact') as $link)
            <a href="{{ $link['href'] }}">{{ $link['label'] }}</a>
          @endforeach
        </div>
      </div>
    </nav>
    <div class="hdr-right">
      <div class="who">
        Who we serve <i></i>
        <div class="drop">
          @foreach (config('wellsports.nav.who_we_serve') as $link)
            <a href="{{ $link['href'] }}">{{ $link['label'] }}</a>
          @endforeach
        </div>
      </div>
      <a class="btn sm" href="#enquiry">Request a quote <svg><use href="#arr"/></svg></a>
    </div>
  </div>
</header>
