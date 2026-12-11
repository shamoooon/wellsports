@extends('admin.layouts.app')
@section('title', $option->exists ? 'Edit '.$option->name : 'New kit option')

@section('content')
@php
  $kb = config('wellsports.kit_builder');
  $cur = $kb['currency'] ?? '£';
  $chosenSports = array_map('intval', old('sports', $option->exists ? $option->sports->modelKeys() : []));
@endphp
<div class="crumb"><a href="{{ route('admin.kit-builder.options.index') }}">Kit options</a> <x-admin.icon name="chevron-right" size="sm" /> {{ $option->exists ? $option->name : 'New kit option' }}</div>
<div class="page-head">
  <h1>{{ $option->exists ? $option->name : 'New kit option' }}</h1>
  <div class="actions">
    @if ($option->exists)
      <form method="POST" action="{{ route('admin.kit-builder.options.duplicate', $option) }}">@csrf<button class="btn btn-secondary" type="submit"><x-admin.icon name="copy" size="sm" /> Duplicate</button></form>
    @endif
    <button class="btn btn-primary" type="submit" form="option-form"><x-admin.icon name="check" size="sm" /> Save</button>
  </div>
</div>
<form id="option-form" method="POST" enctype="multipart/form-data" action="{{ $option->exists ? route('admin.kit-builder.options.update', $option) : route('admin.kit-builder.options.store') }}">
  @csrf @if ($option->exists) @method('PUT') @endif
  <div class="grid g-main">
    <div class="stack">
      <div class="card"><div class="card-head"><h3>Card</h3></div><div class="card-body"><div class="form-grid">
        <div class="field">
          <label for="name">Name <span class="req">*</span></label>
          <input class="input @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name', $option->name) }}" required maxlength="160" placeholder="Full Football Playing Kits">
          @error('name')<div class="error">{{ $message }}</div>@enderror
        </div>
        <div class="field">
          <label for="kit_group_id">Group <span class="req">*</span></label>
          <select class="select @error('kit_group_id') is-invalid @enderror" id="kit_group_id" name="kit_group_id" required>
            <option value="">Choose…</option>
            @foreach ($groups as $g)<option value="{{ $g->id }}" @selected((int) old('kit_group_id', $option->kit_group_id) === $g->id)>{{ $g->name }}</option>@endforeach
          </select>
          @error('kit_group_id')<div class="error">{{ $message }}</div>@enderror
        </div>
        <div class="field">
          <label for="tagline">Tagline</label>
          <input class="input" id="tagline" name="tagline" value="{{ old('tagline', $option->tagline) }}" maxlength="80" placeholder="Best value">
          <div class="help">Small line under the name.</div>
        </div>
        <div class="field">
          <label for="badge">Image badge</label>
          <input class="input" id="badge" name="badge" value="{{ old('badge', $option->badge) }}" maxlength="60" placeholder="Bespoke Designs">
          <div class="help">White pill in the bottom-left corner of the image.</div>
        </div>
        <div class="field">
          <label for="style">Name colour</label>
          <select class="select" id="style" name="style">
            @foreach (\App\Models\KitOption::STYLES as $k => $label)<option value="{{ $k }}" @selected(old('style', $option->style) === $k)>{{ $label }}</option>@endforeach
          </select>
          <div class="help">“Eco” shows the name and tagline in the eco green from Builder settings.</div>
        </div>
        <div class="field">
          <label for="slug">Key</label>
          <input class="input @error('slug') is-invalid @enderror" id="slug" name="slug" value="{{ old('slug', $option->slug) }}" data-slug-from="#name" placeholder="auto-generated">
          @error('slug')<div class="error">{{ $message }}</div>@enderror
        </div>
        <div class="field full">
          <label for="description">Short description <span class="opt">— optional</span></label>
          <textarea class="textarea" id="description" name="description" rows="2" maxlength="1000">{{ old('description', $option->description) }}</textarea>
          <div class="help">Shown in small grey text on the card.</div>
        </div>
        @include('admin.partials.image-field', ['name' => 'image', 'label' => 'Kit image', 'url' => $option->image_url, 'removable' => true, 'help' => 'Transparent PNG, WebP or SVG works best — it sits on a light lavender tile. Up to 5 MB.'])
      </div></div></div>

      <div class="card"><div class="card-head"><div><h3>Pricing</h3><p>Shown as “{{ $kb['price_prefix'] ?? 'From' }} {{ $kb['kids_label'] ?? 'Kids' }} {{ $cur }}x · {{ $kb['adult_label'] ?? 'Adult' }} {{ $cur }}y” and used for the customer’s estimated total. Leave both blank for “Price on request”.</p></div></div><div class="card-body"><div class="form-grid">
        <div class="field">
          <label for="kids_price">{{ $kb['kids_label'] ?? 'Kids' }} price (each)</label>
          <div class="input-group"><span class="addon">{{ $cur }}</span><input class="input @error('kids_price') is-invalid @enderror" id="kids_price" name="kids_price" type="number" step="0.01" min="0" value="{{ old('kids_price', $option->kids_price) }}"></div>
          @error('kids_price')<div class="error">{{ $message }}</div>@enderror
        </div>
        <div class="field">
          <label for="adult_price">{{ $kb['adult_label'] ?? 'Adult' }} price (each)</label>
          <div class="input-group"><span class="addon">{{ $cur }}</span><input class="input @error('adult_price') is-invalid @enderror" id="adult_price" name="adult_price" type="number" step="0.01" min="0" value="{{ old('adult_price', $option->adult_price) }}"></div>
          @error('adult_price')<div class="error">{{ $message }}</div>@enderror
        </div>
        <div class="field">
          <label for="min_quantity">Minimum order <span class="opt">— optional</span></label>
          <input class="input @error('min_quantity') is-invalid @enderror" id="min_quantity" name="min_quantity" type="number" min="1" value="{{ old('min_quantity', $option->min_quantity) }}">
          @error('min_quantity')<div class="error">{{ $message }}</div>@enderror
        </div>
      </div></div></div>

      <div class="card"><div class="card-head"><div><h3>Sports</h3><p>Tick the sports this kit is offered for. Leave all unticked to offer it for <b>every</b> sport.</p></div></div><div class="card-body">
        @if ($sports->isEmpty())
          <p class="muted">No sports yet. <a class="link" href="{{ route('admin.sports.create') }}">Add a sport</a>.</p>
        @else
          <div class="perm-grid">
            @foreach ($sports as $s)
              <label class="check"><input type="checkbox" name="sports[]" value="{{ $s->id }}" @checked(in_array($s->id, $chosenSports, true))><span>{{ $s->name }}@unless ($s->is_active)<small>hidden sport</small>@endunless</span></label>
            @endforeach
          </div>
        @endif
        @error('sports')<div class="error">{{ $message }}</div>@enderror
      </div></div>
    </div>

    <div class="stack sticky">
      <div class="card"><div class="card-head"><h3>Visibility</h3></div><div class="card-body">
        @include('admin.partials.status-toggle', ['name' => 'is_active', 'label' => 'Show in the kit builder', 'checked' => old('is_active', $option->is_active)])
      </div></div>
      @if ($option->exists)
        <div class="card"><div class="card-head"><h3>Preview</h3></div><div class="card-body" style="display:flex;justify-content:center">
          <div style="width:240px;border:1px solid #e3e6ef;border-radius:14px;overflow:hidden;font-family:system-ui,sans-serif;text-align:center">
            <div style="background:#eceef8;height:200px;display:flex;align-items:center;justify-content:center;position:relative;padding:14px">
              @if ($option->image_url)<img src="{{ $option->image_url }}" alt="" style="max-height:100%;max-width:100%;object-fit:contain">@endif
              @if ($option->badge)<span style="position:absolute;left:10px;bottom:10px;background:#fff;border-radius:999px;padding:3px 10px;font-size:12px;font-weight:600">{{ $option->badge }}</span>@endif
            </div>
            <div style="padding:12px">
              <div style="font-weight:600;color:{{ $option->isEco() ? $kb['eco_color'] : '#141a2e' }}">{{ $option->name }}</div>
              @if ($option->tagline)<div style="font-size:13px;color:{{ $option->isEco() ? $kb['eco_color'] : '#141a2e' }}">{{ $option->tagline }}</div>@endif
              @if ($option->kids_price !== null || $option->adult_price !== null)
                <div style="font-size:11px;font-weight:800;text-transform:uppercase;margin-top:6px">{{ $kb['price_prefix'] ?? 'From' }}</div>
                <div style="font-size:12.5px;color:#4a5068">@if ($option->kids_price !== null){{ $kb['kids_label'] ?? 'Kids' }} <b style="color:{{ $kb['accent_color'] }}">{{ \App\Models\KitOption::money($option->kids_price) }}</b>@endif @if ($option->adult_price !== null) {{ $kb['adult_label'] ?? 'Adult' }} <b style="color:{{ $kb['accent_color'] }}">{{ \App\Models\KitOption::money($option->adult_price) }}</b>@endif</div>
              @endif
            </div>
          </div>
        </div></div>
        <div class="card"><div class="card-body"><dl class="dl" style="grid-template-columns:110px 1fr">
          <dt>Updated</dt><dd>{{ $option->updated_at?->diffForHumans() }}</dd>
        </dl></div></div>
        <button class="btn btn-danger btn-block" type="submit" form="delete-option-form"><x-admin.icon name="trash" size="sm" /> Delete kit option</button>
      @endif
    </div>
  </div>
</form>
@if ($option->exists)
  <form id="delete-option-form" method="POST" action="{{ route('admin.kit-builder.options.destroy', $option) }}" data-confirm="Delete “{{ $option->name }}”? Past requests keep their copy of this kit." data-confirm-title="Delete kit option?">@csrf @method('DELETE')</form>
@endif
@endsection
