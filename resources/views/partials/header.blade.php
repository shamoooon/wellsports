<header class="site">
  <div class="wrap">
    <a class="logo" href="{{ route('home') }}">
      <img src="{{ asset('images/well-sports-logo.png') }}" alt="{{ config('wellsports.brand.name') }}">
    </a>
    <nav class="main" aria-label="Primary navigation">
      <a class="item on" href="{{ route('home') }}">
        <div class="t">Overview</div>
      </a>
      <div class="item">
        <div class="t">Collection <i></i></div>
        <div class="drop">
          @foreach (config('wellsports.nav.products') as $link)
            <a href="{{ $link['href'] }}">{{ $link['label'] }}</a>
          @endforeach
        </div>
      </div>
      <div class="item">
        <div class="t">Our Story <i></i></div>
        <div class="drop">
          @foreach (config('wellsports.nav.about') as $link)
            <a href="{{ $link['href'] }}">{{ $link['label'] }}</a>
          @endforeach
        </div>
      </div>
      <div class="item">
        <div class="t">Let's Connect <i></i></div>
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
