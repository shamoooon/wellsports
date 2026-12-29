@php
  $socialLabels = ['facebook' => 'Facebook', 'instagram' => 'Instagram', 'x' => 'X', 'linkedin' => 'LinkedIn', 'youtube' => 'YouTube', 'tiktok' => 'TikTok'];
  $socials = collect(config('wellsports.social', []))->filter();
  $privacyUrl = \App\Models\Page::urlFor('privacy-policy');
  $termsUrl = \App\Models\Page::urlFor('terms');
@endphp
<footer>
  <div class="wrap">
    <div class="cols">
      <div>
        <a class="lg" href="{{ route('home') }}"><img src="{{ media_url(config('wellsports.brand.logo_white')) }}" alt="{{ config('wellsports.brand.name') }}"></a>
        <p>{{ config('wellsports.brand.footer_tagline') }}</p>
        @if ($socials->isNotEmpty())
          <ul class="social">
            @foreach ($socials as $network => $url)
              <li><a href="{{ $url }}" target="_blank" rel="noopener noreferrer">{{ $socialLabels[$network] ?? ucfirst($network) }}</a></li>
            @endforeach
          </ul>
        @endif
      </div>
      <div>
        <h4>Explore</h4>
        <ul>
          @foreach (config('wellsports.footer_columns.explore') as $link)
            <li><a href="{{ site_link($link['href']) }}">{{ $link['label'] }}</a></li>
          @endforeach
        </ul>
      </div>
      <div>
        <h4>Help</h4>
        <ul>
          @foreach (config('wellsports.footer_columns.help') as $link)
            <li><a href="{{ $link['label'] === 'Size guide' && ($sizeGuideUrl = \App\Models\Page::urlFor('size-guide')) ? $sizeGuideUrl : site_link($link['href']) }}">{{ $link['label'] }}</a></li>
          @endforeach
          @if ($navHasFaq)
            <li><a href="{{ route('faq') }}">FAQs</a></li>
          @endif
        </ul>
      </div>
      <div>
        <h4>Contact</h4>
        <ul>
          <li><a href="{{ config('wellsports.brand.phone_href') }}">{{ config('wellsports.brand.phone') }}</a></li>
          <li><a href="mailto:{{ config('wellsports.brand.business_email') }}">{{ config('wellsports.brand.business_email') }}</a></li>
          @if (config('wellsports.brand.email'))
            <li><a href="mailto:{{ config('wellsports.brand.email') }}">{{ config('wellsports.brand.email') }}</a></li>
          @endif
          @if (count((array) config('wellsports.brand.address_lines')))
            <li>{!! collect(config('wellsports.brand.address_lines'))->map(fn ($l) => e($l))->implode('<br>') !!}</li>
          @endif
          @if (config('wellsports.brand.website_url'))
            <li><a href="{{ config('wellsports.brand.website_url') }}" target="_blank" rel="noopener noreferrer">{{ config('wellsports.brand.website') }}</a></li>
          @endif
        </ul>
      </div>
    </div>
    <div class="legal">
      <span>{{ config('wellsports.brand.copyright') }}</span>
      <span>
        @if ($privacyUrl)<a href="{{ $privacyUrl }}">Privacy</a>@else Privacy @endif
        &nbsp;·&nbsp;
        @if ($termsUrl)<a href="{{ $termsUrl }}">Terms</a>@else Terms @endif
      </span>
    </div>
  </div>
</footer>
