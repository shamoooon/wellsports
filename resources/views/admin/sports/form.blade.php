@extends('admin.layouts.app')
@section('title', $sport->exists ? 'Edit '.$sport->name : 'New sport')

@section('content')
<div class="crumb"><a href="{{ route('admin.sports.index') }}">Sports</a> <x-admin.icon name="chevron-right" size="sm" /> {{ $sport->exists ? $sport->name : 'New sport' }}</div>
<div class="page-head">
  <h1>{{ $sport->exists ? $sport->name : 'New sport' }}</h1>
  <div class="actions">
    @if ($sport->exists && $sport->is_active)<a class="btn btn-secondary" href="{{ route('sports.show', $sport) }}" target="_blank" rel="noopener"><x-admin.icon name="external" size="sm" /> View live</a>@endif
    <button class="btn btn-primary" type="submit" form="sport-form"><x-admin.icon name="check" size="sm" /> Save</button>
  </div>
</div>
<form id="sport-form" method="POST" enctype="multipart/form-data" action="{{ $sport->exists ? route('admin.sports.update', $sport) : route('admin.sports.store') }}">
  @csrf @if ($sport->exists) @method('PUT') @endif
  <div class="grid g-main">
    <div class="stack">
      <div class="card"><div class="card-head"><h3>Details</h3></div><div class="card-body"><div class="form-grid">
        <div class="field">
          <label for="name">Name <span class="req">*</span></label>
          <input class="input @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name', $sport->name) }}" required maxlength="80">
          @error('name')<div class="error">{{ $message }}</div>@enderror
        </div>
        <div class="field">
          <label for="slug">URL slug</label>
          <div class="input-group"><span class="addon">/sports/</span><input class="input @error('slug') is-invalid @enderror" id="slug" name="slug" value="{{ old('slug', $sport->slug) }}" data-slug-from="#name" placeholder="auto-generated"></div>
          @error('slug')<div class="error">{{ $message }}</div>@enderror
        </div>
        <div class="field full">
          <label for="description">Description</label>
          <textarea class="textarea" id="description" name="description" rows="3">{{ old('description', $sport->description) }}</textarea>
          <div class="help">Intro text on the sport’s product page.</div>
        </div>
        <div class="field full">
          <label for="href">Custom card link <span class="opt">— optional</span></label>
          <input class="input" id="href" name="href" value="{{ old('href', $sport->href === '#enquiry' ? '' : $sport->href) }}" placeholder="Leave blank to open the sport’s product page">
        </div>
        @include('admin.partials.image-field', ['name' => 'image', 'label' => 'Tile image', 'url' => $sport->image_url, 'removable' => true, 'wide' => true])
        <div class="field full"><label for="image_alt">Image alt text</label><input class="input" id="image_alt" name="image_alt" value="{{ old('image_alt', $sport->image_alt) }}" maxlength="255"></div>
      </div></div></div>
      <div class="card"><div class="card-head"><h3>SEO</h3></div><div class="card-body">@include('admin.partials.seo-fields', ['model' => $sport, 'base' => 'sports/'])</div></div>
    </div>
    <div class="stack sticky">
      <div class="card"><div class="card-head"><h3>Visibility</h3></div><div class="card-body">
        @include('admin.partials.status-toggle', ['name' => 'is_active', 'label' => 'Visible on website', 'checked' => old('is_active', $sport->is_active)])
      </div></div>
    </div>
  </div>
</form>
@endsection
