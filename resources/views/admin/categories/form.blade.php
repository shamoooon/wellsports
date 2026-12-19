@extends('admin.layouts.app')
@section('title', $category->exists ? 'Edit '.$category->name : 'New category')

@section('content')
<div class="crumb"><a href="{{ route('admin.categories.index') }}">Categories</a> <x-admin.icon name="chevron-right" size="sm" /> {{ $category->exists ? $category->name : 'New category' }}</div>
<div class="page-head">
  <h1>{{ $category->exists ? $category->name : 'New category' }}</h1>
  <div class="actions">
    @if ($category->exists && $category->isVisible())<a class="btn btn-secondary" href="{{ $category->url }}" target="_blank" rel="noopener"><x-admin.icon name="external" size="sm" /> View live</a>@endif
    <button class="btn btn-primary" type="submit" form="cat-form"><x-admin.icon name="check" size="sm" /> {{ $category->exists ? 'Save changes' : 'Create category' }}</button>
  </div>
</div>

<form id="cat-form" method="POST" enctype="multipart/form-data" action="{{ $category->exists ? route('admin.categories.update', $category) : route('admin.categories.store') }}">
  @csrf @if ($category->exists) @method('PUT') @endif
  <div class="grid g-main">
    <div class="stack">
      <div class="card">
        <div class="card-head"><h3>Details</h3></div>
        <div class="card-body">
          <div class="form-grid">
            <div class="field">
              <label for="name">Name <span class="req">*</span></label>
              <input class="input @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name', $category->name) }}" required maxlength="120">
              @error('name')<div class="error">{{ $message }}</div>@enderror
            </div>
            <div class="field">
              <label for="slug">URL slug</label>
              <div class="input-group"><span class="addon">/categories/</span><input class="input @error('slug') is-invalid @enderror" id="slug" name="slug" value="{{ old('slug', $category->slug) }}" data-slug-from="#name" placeholder="auto-generated"></div>
              @error('slug')<div class="error">{{ $message }}</div>@enderror
            </div>
            <div class="field full">
              <label for="parent_id">Parent category</label>
              @if ($childCount)
                <select class="select" id="parent_id" disabled><option>— None (main category) —</option></select>
                <div class="help">This category has {{ $childCount }} {{ \Illuminate\Support\Str::plural('subcategory', $childCount) }}, so it must stay a main category.</div>
              @else
                <select class="select @error('parent_id') is-invalid @enderror" id="parent_id" name="parent_id">
                  <option value="">— None (main category) —</option>
                  @foreach ($parents as $p)<option value="{{ $p->id }}" @selected(old('parent_id', $category->parent_id) == $p->id)>{{ $p->name }}{{ $p->is_active ? '' : ' (hidden)' }}</option>@endforeach
                </select>
                <div class="help">Choose a parent to make this a subcategory of it.</div>
              @endif
              @error('parent_id')<div class="error">{{ $message }}</div>@enderror
            </div>
            <div class="field full">
              <label for="tag">Card tagline</label>
              <input class="input" id="tag" name="tag" value="{{ old('tag', $category->tag) }}" maxlength="120" placeholder="e.g. Compression fit">
              <div class="help">Shown under the name on the homepage card.</div>
            </div>
            <div class="field full">
              <label for="description">Description</label>
              <textarea class="textarea" id="description" name="description" rows="4">{{ old('description', $category->description) }}</textarea>
              <div class="help">Intro text at the top of the category page.</div>
            </div>
            @include('admin.partials.image-field', ['name' => 'image', 'label' => 'Category image', 'url' => $category->image_url, 'removable' => true, 'wide' => true])
            <div class="field full">
              <label for="image_alt">Image alt text</label>
              <input class="input" id="image_alt" name="image_alt" value="{{ old('image_alt', $category->image_alt) }}" maxlength="255">
            </div>
          </div>
        </div>
      </div>
      <div class="card">
        <div class="card-head"><h3>SEO</h3></div>
        <div class="card-body">@include('admin.partials.seo-fields', ['model' => $category, 'base' => 'categories/'])</div>
      </div>
    </div>
    <div class="stack sticky">
      <div class="card"><div class="card-head"><h3>Visibility</h3></div><div class="card-body">
        @include('admin.partials.status-toggle', ['name' => 'is_active', 'label' => 'Visible on website', 'help' => 'Hidden categories, their subcategories and products are not shown.', 'checked' => old('is_active', $category->is_active)])
        @include('admin.partials.status-toggle', ['name' => 'show_on_home', 'label' => 'Show on homepage', 'help' => 'Include in “Beyond match day”. Main categories only.', 'checked' => old('show_on_home', $category->show_on_home)])
      </div></div>
      @if ($category->exists)
        <div class="card"><div class="card-body">
          <dl class="dl"><dt>Products</dt><dd><a class="link" href="{{ route('admin.products.index', ['category' => $category->id]) }}">{{ \App\Models\Product::whereIn('category_id', $category->familyIds())->count() }}</a></dd>@unless ($category->parent_id)<dt>Subcategories</dt><dd>{{ $childCount }} · <a class="link" href="{{ route('admin.categories.create', ['parent' => $category->id]) }}">Add</a></dd>@endunless<dt>Created</dt><dd>{{ $category->created_at->format('j M Y') }}</dd></dl>
        </div></div>
      @endif
    </div>
  </div>
</form>
@endsection
