{{-- One selectable kit card. Expects $option, $kb, $checked, $name (input name) --}}
@php
  $sportIds = $option->sports->modelKeys();
@endphp
<label class="kb-card {{ $option->isEco() ? 'is-eco' : '' }} {{ $checked ? 'is-selected' : '' }}" data-kit-card data-kit-id="{{ $option->id }}" data-sports="{{ implode(',', $sportIds) }}">
  <input class="kb-card-input" type="checkbox" name="{{ $name }}" value="{{ $option->id }}" @checked($checked)
    data-kit-name="{{ $option->name }}" data-group="{{ $option->group?->name }}">
  <span class="kb-tick" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M5 12.5l4.2 4.2L19 7"/></svg></span>
  <span class="kb-card-img">
    @if ($option->image_url)
      <img src="{{ $option->image_url }}" alt="{{ $option->name }}" loading="lazy">
    @else
      <svg class="kb-card-ph" viewBox="0 0 24 24" aria-hidden="true"><path d="M8 3l-5 3 2 4 2-1v12h10V9l2 1 2-4-5-3c0 1.7-1.8 3-4 3S8 4.7 8 3z"/></svg>
    @endif
    @if (filled($option->badge))<span class="kb-badge">{{ $option->badge }}</span>@endif
  </span>
  <span class="kb-card-body">
    <span class="kb-card-name">{{ $option->name }}</span>
    @if (filled($option->tagline))<span class="kb-card-tagline">{{ $option->tagline }}</span>@endif
    @if (filled($option->description))<span class="kb-card-desc">{{ $option->description }}</span>@endif
  </span>
</label>
