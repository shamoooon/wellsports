<!-- SIZE GUIDE -->
@php($size = config('wellsports.sections.size'))
<div class="size" id="size">
  <div class="wrap">
    <svg class="rule" viewBox="0 0 70 30">
      <rect x="2" y="6" width="66" height="18" transform="rotate(-12 35 15)"/>
      <path d="M12 8v6M22 6v4M32 4v6M42 2v4M52 0v4" transform="translate(0 6) rotate(-12 35 15)"/>
    </svg>
    <div>
      <h3 class="disp">{{ $size['title'] }}</h3>
      <p>{{ $size['text'] }}</p>
    </div>
    <a class="arrow-link cl" href="{{ site_link($size['link_href'] ?: (\App\Models\Page::urlFor('size-guide') ?? '#enquiry')) }}">{{ $size['link_label'] }}</a>
  </div>
</div>
