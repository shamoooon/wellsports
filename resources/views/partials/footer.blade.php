<footer>
  <div class="wrap">
    <div class="cols">
      <div>
        <span class="lg"><img src="{{ asset('images/well-sports-logo-white.png') }}" alt="{{ config('wellsports.brand.name') }}"></span>
        <p>{{ config('wellsports.brand.footer_tagline') }}</p>
      </div>
      <div>
        <h4>Explore</h4>
        <ul>
          @foreach (config('wellsports.footer_columns.explore') as $link)
            <li><a href="{{ $link['href'] }}">{{ $link['label'] }}</a></li>
          @endforeach
        </ul>
      </div>
      <div>
        <h4>Help</h4>
        <ul>
          @foreach (config('wellsports.footer_columns.help') as $link)
            <li><a href="{{ $link['href'] }}">{{ $link['label'] }}</a></li>
          @endforeach
        </ul>
      </div>
      <div>
        <h4>Contact</h4>
        <ul>
          <li><a href="{{ config('wellsports.brand.phone_href') }}">{{ config('wellsports.brand.phone') }}</a></li>
          <li>{{ config('wellsports.brand.address_lines.0') }}<br>{{ config('wellsports.brand.address_lines.1') }}</li>
          <li><a href="{{ config('wellsports.brand.website_url') }}" target="_blank" rel="noopener noreferrer">{{ config('wellsports.brand.website') }}</a></li>
        </ul>
      </div>
    </div>
    <div class="legal">
      <span>{{ config('wellsports.brand.copyright') }}</span>
      <span>Privacy &nbsp;·&nbsp; Terms</span>
    </div>
  </div>
</footer>
