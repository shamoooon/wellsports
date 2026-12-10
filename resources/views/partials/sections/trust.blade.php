<div class="trust">
  <div class="wrap">
    @foreach (config('wellsports.trust_items') as $item)
      <div class="it">
        @switch($item['icon'])
          @case('crest')
            <svg viewBox="0 0 32 32"><path d="M10 4 L13 4 Q16 9 19 4 L22 4 L29 9 L26 15 L23 13 L23 28 L9 28 L9 13 L6 15 L3 9Z"/></svg>
            @break
          @case('numbers')
            <svg viewBox="0 0 32 32"><path d="M10 4 L13 4 Q16 9 19 4 L22 4 L29 9 L26 15 L23 13 L23 28 L9 28 L9 13 L6 15 L3 9Z"/><path d="M14 14v8M18 14v8"/></svg>
            @break
          @case('support')
            <svg viewBox="0 0 32 32"><path d="M5 18v-3a11 11 0 0122 0v3"/><rect x="4" y="17" width="5" height="8" rx="2"/><rect x="23" y="17" width="5" height="8" rx="2"/></svg>
            @break
          @case('factory')
            <svg viewBox="0 0 32 32"><path d="M3 28V12l8 5v-5l8 5v-5l8 5V6h2v22z"/></svg>
            @break
        @endswitch
        {{ $item['label'] }}
      </div>
    @endforeach
  </div>
</div>
