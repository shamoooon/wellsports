<!-- MEDIA -->
@php($head = config('wellsports.sections.media'))
<section class="media" id="media">
  <div class="wrap">
    <div class="sec-head rv" style="grid-template-columns:1fr 1fr">
      <div>
        <div class="eyebrow">{{ $head['eyebrow'] }}</div>
        <h2 class="disp">{!! nl2br(e($head['title']), false) !!}</h2>
      </div>
      <p>{{ $head['intro'] }}</p>
    </div>
    <div class="grid rv">
      @foreach (array_slice($head['items'] ?? [], 0, 3) as $item)
        @php($tagName = !empty($item['video_url']) ? 'a' : 'div')
        <{{ $tagName }} @if (!empty($item['video_url'])) href="{{ $item['video_url'] }}" target="_blank" rel="noopener noreferrer" aria-label="Play {{ $item['caption'] ?? 'video' }}" @endif>
          @if (!empty($item['image']))
            <img class="media-img" src="{{ media_url($item['image']) }}" alt="{{ $item['caption'] ?? $item['tag'] ?? $head['title'] }}" loading="lazy" decoding="async">
          @else
            <div class="ph">@if (!empty($item['tag']))<span class="tag">{{ $item['tag'] }}</span>@endif</div>
          @endif
          @if ($loop->first || !empty($item['video_url']))
            <span class="play"><svg viewBox="0 0 24 24"><path d="M6 3l15 9-15 9z"/></svg></span>
          @endif
          @if (!empty($item['caption']))<span class="cap">{{ $item['caption'] }}</span>@endif
        </{{ $tagName }}>
      @endforeach
    </div>
  </div>
</section>
