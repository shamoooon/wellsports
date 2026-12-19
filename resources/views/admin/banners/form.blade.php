@extends('admin.layouts.app')
@section('title', $banner->exists ? 'Edit banner' : 'New banner')

@section('content')
<div class="crumb"><a href="{{ route('admin.banners.index') }}">Hero banners</a> <x-admin.icon name="chevron-right" size="sm" /> {{ $banner->exists ? 'Edit' : 'New' }}</div>
<div class="page-head"><h1>{{ $banner->exists ? 'Edit banner' : 'New banner' }}</h1>
  <div class="actions"><button class="btn btn-primary" type="submit" form="banner-form"><x-admin.icon name="check" size="sm" /> Save banner</button></div></div>
<form id="banner-form" method="POST" enctype="multipart/form-data" action="{{ $banner->exists ? route('admin.banners.update', $banner) : route('admin.banners.store') }}">
  @csrf @if ($banner->exists) @method('PUT') @endif
  <div class="grid g-main">
    <div class="stack">
      <div class="card"><div class="card-head"><h3>Text</h3></div><div class="card-body"><div class="form-grid">
        <div class="field full"><label for="eyebrow">Eyebrow</label><input class="input" id="eyebrow" name="eyebrow" value="{{ old('eyebrow', $banner->eyebrow) }}" maxlength="160" placeholder="Custom teamwear · Designed in the UK"></div>
        <div class="field">
          <label for="title_lines">Headline lines <span class="req">*</span></label>
          <textarea class="textarea @error('title_lines') is-invalid @enderror" id="title_lines" name="title_lines" rows="2" required placeholder="Your team&#10;Your colours">{{ old('title_lines', $banner->title_lines) }}</textarea>
          <div class="help">One line per row.</div>
          @error('title_lines')<div class="error">{{ $message }}</div>@enderror
        </div>
        <div class="field"><label for="title_accent">Accent line <span class="opt">(red)</span></label><input class="input" id="title_accent" name="title_accent" value="{{ old('title_accent', $banner->title_accent) }}" maxlength="120" placeholder="Your identity"></div>
        <div class="field full"><label for="subtitle">Subtitle</label><textarea class="textarea" id="subtitle" name="subtitle" rows="2" maxlength="500">{{ old('subtitle', $banner->subtitle) }}</textarea></div>
        <div class="field"><label for="primary_label">Primary button label</label><input class="input" id="primary_label" name="primary_label" value="{{ old('primary_label', $banner->primary_label) }}"></div>
        <div class="field"><label for="primary_href">Primary button link</label><input class="input" id="primary_href" name="primary_href" value="{{ old('primary_href', $banner->primary_href) }}" placeholder="#enquiry or /products"></div>
        <div class="field"><label for="secondary_label">Secondary link label</label><input class="input" id="secondary_label" name="secondary_label" value="{{ old('secondary_label', $banner->secondary_label) }}"></div>
        <div class="field"><label for="secondary_href">Secondary link</label><input class="input" id="secondary_href" name="secondary_href" value="{{ old('secondary_href', $banner->secondary_href) }}" placeholder="#sports"></div>
      </div></div></div>
      <div class="card"><div class="card-head"><h3>Image</h3></div><div class="card-body"><div class="form-grid">
        @include('admin.partials.image-field', ['name' => 'image', 'label' => 'Banner image', 'url' => $banner->image_url, 'wide' => true, 'help' => 'Landscape, at least 1600px wide. JPG/WebP up to 5 MB.'])
        <div class="field full"><label for="image_alt">Image alt text</label><input class="input" id="image_alt" name="image_alt" value="{{ old('image_alt', $banner->image_alt) }}"></div>
      </div></div></div>
    </div>
    <div class="stack sticky"><div class="card"><div class="card-head"><h3>Visibility</h3></div><div class="card-body">
      @include('admin.partials.status-toggle', ['name' => 'is_active', 'label' => 'Show on homepage', 'checked' => old('is_active', $banner->is_active)])
    </div></div></div>
  </div>
</form>
@endsection
