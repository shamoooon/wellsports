@extends('admin.layouts.app')
@section('title', $product->exists ? 'Edit '.$product->name : 'New product')

@section('content')
@php
  $specs = old('specifications', $product->specifications ?? []);
  $options = old('options', $product->options ?? []);
  $tiers = old('price_tiers', $product->price_tiers ?? []);
@endphp
<div class="crumb"><a href="{{ route('admin.products.index') }}">Products</a> <x-admin.icon name="chevron-right" size="sm" /> {{ $product->exists ? $product->name : 'New product' }}</div>
<div class="page-head">
  <div>
    <h1>{{ $product->exists ? $product->name : 'New product' }}</h1>
    @if ($product->exists)<p>Last updated {{ $product->updated_at->diffForHumans() }} · {{ $product->enquiries()->count() }} inquiries</p>@endif
  </div>
  <div class="actions">
    @if ($product->exists)
      @if ($product->isPublished())<a class="btn btn-secondary" href="{{ $product->url }}" target="_blank" rel="noopener"><x-admin.icon name="external" size="sm" /> View live</a>@endif
      <form method="POST" action="{{ route('admin.products.duplicate', $product) }}">@csrf<button class="btn btn-secondary" type="submit"><x-admin.icon name="copy" size="sm" /> Duplicate</button></form>
    @endif
    <button class="btn btn-primary" type="submit" form="product-form"><x-admin.icon name="check" size="sm" /> {{ $product->exists ? 'Save changes' : 'Create product' }}</button>
  </div>
</div>

<form id="product-form" method="POST" enctype="multipart/form-data" action="{{ $product->exists ? route('admin.products.update', $product) : route('admin.products.store') }}" data-tabs-scope>
  @csrf
  @if ($product->exists) @method('PUT') @endif

  <div class="grid g-main">
    <div>
      <div class="tabs-bar" data-tabs>
        <button type="button" data-tab="general">General</button>
        <button type="button" data-tab="pricing">Pricing &amp; MOQ</button>
        <button type="button" data-tab="specs">Specifications</button>
        <button type="button" data-tab="images">Images @if ($product->exists)<span class="badge plain tone-gray">{{ $product->images->count() }}</span>@endif</button>
        <button type="button" data-tab="seo">SEO</button>
      </div>

      {{-- General --}}
      <div class="card" data-tab-panel="general">
        <div class="card-body">
          <div class="form-grid">
            <div class="field full">
              <label for="name">Product name <span class="req">*</span></label>
              <input class="input @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name', $product->name) }}" required maxlength="160">
              @error('name')<div class="error">{{ $message }}</div>@enderror
            </div>
            <div class="field">
              <label for="slug">URL slug</label>
              <div class="input-group"><span class="addon">/products/</span><input class="input @error('slug') is-invalid @enderror" id="slug" name="slug" value="{{ old('slug', $product->slug) }}" data-slug-from="#name" placeholder="auto-generated"></div>
              @error('slug')<div class="error">{{ $message }}</div>@enderror
              @if ($product->exists)<div class="help">Changing it creates a 301 redirect from the old URL automatically.</div>@endif
            </div>
            <div class="field">
              <label for="sku">SKU / product code</label>
              <input class="input @error('sku') is-invalid @enderror" id="sku" name="sku" value="{{ old('sku', $product->sku) }}" maxlength="80">
              @error('sku')<div class="error">{{ $message }}</div>@enderror
            </div>
            <div class="field full">
              <label for="short_description">Short description</label>
              <textarea class="textarea @error('short_description') is-invalid @enderror" id="short_description" name="short_description" rows="2" data-count="500" maxlength="500">{{ old('short_description', $product->short_description) }}</textarea>
              <div class="help">Shown under the product title and used as the meta description fallback.</div>
            </div>
            <div class="field full">
              <label for="description">Full description</label>
              <textarea class="textarea tall @error('description') is-invalid @enderror" id="description" name="description">{{ old('description', $product->description) }}</textarea>
              <div class="help">Supports Markdown: <code>## Heading</code>, <code>**bold**</code>, <code>- bullet</code>, <code>[link](https://…)</code>.</div>
              @error('description')<div class="error">{{ $message }}</div>@enderror
            </div>
          </div>
        </div>
      </div>

      {{-- Pricing --}}
      <div class="card" data-tab-panel="pricing">
        <div class="card-head"><div><h3>Pricing &amp; order quantities</h3><p>All optional — leave price empty to show “request a quote” only.</p></div></div>
        <div class="card-body">
          <div class="form-grid">
            <div class="field">
              <label for="price">Starting price</label>
              <div class="input-group"><span class="addon">{{ config('wellsports.catalogue.currency') }}</span><input class="input @error('price') is-invalid @enderror" id="price" name="price" type="number" step="0.01" min="0" value="{{ old('price', $product->price) }}"></div>
              @error('price')<div class="error">{{ $message }}</div>@enderror
            </div>
            <div class="field">
              <label for="price_unit">Price unit</label>
              <input class="input" id="price_unit" name="price_unit" value="{{ old('price_unit', $product->price_unit) }}" placeholder="e.g. piece, kit, set">
            </div>
            <div class="field">
              <label for="moq">Minimum order quantity (MOQ)</label>
              <input class="input @error('moq') is-invalid @enderror" id="moq" name="moq" type="number" min="1" value="{{ old('moq', $product->moq) }}">
              @error('moq')<div class="error">{{ $message }}</div>@enderror
            </div>
            <div class="field">
              <label for="lead_time">Lead time</label>
              <input class="input" id="lead_time" name="lead_time" value="{{ old('lead_time', $product->lead_time) }}" placeholder="e.g. 3–4 weeks">
            </div>
          </div>

          <div class="section-title mt-3">Quantity rates</div>
          <div class="help mb-2">Set a unit rate per quantity range, e.g. 10–50 at 10.00, 51–100 at 9.00. Leave “To qty” empty to run up to the next range (or “and above” on the last one).</div>
          <div class="repeater" data-repeater data-max="12">
            <div data-repeater-list>
              @foreach ($tiers as $i => $tier)
                <div class="r-row inline" data-row style="--cols:3">
                  <div class="input-group"><span class="addon">From qty</span><input class="input" type="number" min="1" name="price_tiers[{{ $i }}][min_qty]" value="{{ $tier['min_qty'] ?? '' }}"></div>
                  <div class="input-group"><span class="addon">To qty</span><input class="input" type="number" min="1" name="price_tiers[{{ $i }}][max_qty]" value="{{ $tier['max_qty'] ?? '' }}" placeholder="and above"></div>
                  <div class="input-group"><span class="addon">{{ config('wellsports.catalogue.currency') }}</span><input class="input" type="number" step="0.01" min="0" name="price_tiers[{{ $i }}][price]" value="{{ $tier['price'] ?? '' }}" placeholder="unit price"></div>
                  <button class="btn btn-ghost btn-icon btn-sm" type="button" data-repeater-remove aria-label="Remove rate"><x-admin.icon name="x" size="sm" /></button>
                </div>
              @endforeach
            </div>
            <template>
              <div class="r-row inline" data-row style="--cols:3">
                <div class="input-group"><span class="addon">From qty</span><input class="input" type="number" min="1" name="price_tiers[__INDEX__][min_qty]"></div>
                  <div class="input-group"><span class="addon">To qty</span><input class="input" type="number" min="1" name="price_tiers[__INDEX__][max_qty]" placeholder="and above"></div>
                <div class="input-group"><span class="addon">{{ config('wellsports.catalogue.currency') }}</span><input class="input" type="number" step="0.01" min="0" name="price_tiers[__INDEX__][price]" placeholder="unit price"></div>
                <button class="btn btn-ghost btn-icon btn-sm" type="button" data-repeater-remove aria-label="Remove rate"><x-admin.icon name="x" size="sm" /></button>
              </div>
            </template>
            <button class="btn btn-secondary btn-sm r-add" type="button" data-repeater-add><x-admin.icon name="plus" size="sm" /> Add rate</button>
            @php($tierErrors = collect($errors->get('price_tiers'))->merge(collect($errors->get('price_tiers.*'))->flatten())->unique())
            @foreach ($tierErrors as $message)<div class="error">{{ $message }}</div>@endforeach
          </div>
        </div>
      </div>

      {{-- Specs --}}
      <div class="card" data-tab-panel="specs">
        <div class="card-head"><div><h3>Specifications</h3><p>Shown as a table on the product page.</p></div></div>
        <div class="card-body">
          <div class="repeater" data-repeater data-max="40">
            <div data-repeater-list>
              @foreach ($specs as $i => $spec)
                <div class="r-row inline" data-row style="--cols:3">
                  <input class="input" name="specifications[{{ $i }}][label]" value="{{ $spec['label'] ?? '' }}" placeholder="Label, e.g. Fabric" aria-label="Specification label">
                  <input class="input" name="specifications[{{ $i }}][value]" value="{{ $spec['value'] ?? '' }}" placeholder="Value, e.g. 140gsm polyester" aria-label="Specification value">
                  <button class="btn btn-ghost btn-icon btn-sm" type="button" data-repeater-remove aria-label="Remove"><x-admin.icon name="x" size="sm" /></button>
                </div>
              @endforeach
            </div>
            <template>
              <div class="r-row inline" data-row style="--cols:3">
                <input class="input" name="specifications[__INDEX__][label]" placeholder="Label, e.g. Fabric" aria-label="Specification label">
                <input class="input" name="specifications[__INDEX__][value]" placeholder="Value, e.g. 140gsm polyester" aria-label="Specification value">
                <button class="btn btn-ghost btn-icon btn-sm" type="button" data-repeater-remove aria-label="Remove"><x-admin.icon name="x" size="sm" /></button>
              </div>
            </template>
            <button class="btn btn-secondary btn-sm r-add" type="button" data-repeater-add><x-admin.icon name="plus" size="sm" /> Add specification</button>
          </div>
        </div>
      </div>
      <div class="card" data-tab-panel="specs">
        <div class="card-head"><div><h3>Attributes &amp; options</h3><p>e.g. Sizes, Colours, Fabrics. Separate values with commas.</p></div></div>
        <div class="card-body">
          <div class="repeater" data-repeater data-max="20">
            <div data-repeater-list>
              @foreach ($options as $i => $option)
                <div class="r-row inline" data-row style="--cols:3">
                  <input class="input" name="options[{{ $i }}][name]" value="{{ $option['name'] ?? '' }}" placeholder="Attribute, e.g. Sizes" aria-label="Attribute name">
                  <input class="input" name="options[{{ $i }}][values]" value="{{ $option['values'] ?? '' }}" placeholder="XS, S, M, L, XL" aria-label="Attribute values">
                  <button class="btn btn-ghost btn-icon btn-sm" type="button" data-repeater-remove aria-label="Remove"><x-admin.icon name="x" size="sm" /></button>
                </div>
              @endforeach
            </div>
            <template>
              <div class="r-row inline" data-row style="--cols:3">
                <input class="input" name="options[__INDEX__][name]" placeholder="Attribute, e.g. Sizes" aria-label="Attribute name">
                <input class="input" name="options[__INDEX__][values]" placeholder="XS, S, M, L, XL" aria-label="Attribute values">
                <button class="btn btn-ghost btn-icon btn-sm" type="button" data-repeater-remove aria-label="Remove"><x-admin.icon name="x" size="sm" /></button>
              </div>
            </template>
            <button class="btn btn-secondary btn-sm r-add" type="button" data-repeater-add><x-admin.icon name="plus" size="sm" /> Add attribute</button>
          </div>
        </div>
      </div>

      {{-- Images --}}
      <div class="card" data-tab-panel="images">
        <div class="card-head"><div><h3>Image gallery</h3><p>Drag to reorder. The main image is used on cards and in search results.</p></div></div>
        <div class="card-body">
          <div class="dropzone">
            <input type="file" name="images[]" multiple accept="image/jpeg,image/png,image/webp,image/gif,image/svg+xml" aria-label="Upload product images">
            <div class="dz-ico"><x-admin.icon name="upload" /></div>
            <b data-dz-label>Drop images here or click to browse</b>
            <small>JPG, PNG, WebP, GIF or SVG · up to 5 MB each · uploaded when you save</small>
            <div class="dz-files"></div>
          </div>
          @error('images.*')<div class="error">{{ $message }}</div>@enderror

          @if ($product->exists && $product->images->isNotEmpty())
            <div class="gallery-grid mt-3" data-sortable="{{ route('admin.products.images.reorder', $product) }}" data-axis="x">
              @foreach ($product->images as $image)
                <div class="g-item {{ $image->is_primary ? 'primary' : '' }}" data-id="{{ $image->id }}">
                  <div class="g-img">
                    <img src="{{ $image->url }}" alt="{{ $image->alt }}" loading="lazy">
                    @if ($image->is_primary)<span class="g-flag">Main</span>@endif
                    <span class="g-drag" title="Drag to reorder"><x-admin.icon name="grip" size="sm" /></span>
                  </div>
                  <div class="g-body">
                    <input class="input {{ $image->alt ? '' : 'warn-alt' }}" name="alt" value="{{ $image->alt }}" form="img-alt-{{ $image->id }}" placeholder="Alt text (describe the image)" aria-label="Alt text">
                    <div class="g-acts">
                      <button class="btn btn-secondary btn-xs" type="submit" form="img-alt-{{ $image->id }}">Save alt</button>
                      <label class="btn btn-ghost btn-xs file-btn" title="Replace image file">Replace<input type="file" name="file" accept="image/*" form="img-replace-{{ $image->id }}" data-autosubmit></label>
                      @unless ($image->is_primary)<button class="btn btn-ghost btn-xs" type="submit" form="img-primary-{{ $image->id }}" title="Set as main image">★</button>@endunless
                      <button class="btn btn-ghost btn-xs" type="submit" form="img-delete-{{ $image->id }}" title="Delete image" style="color:var(--red)"><x-admin.icon name="trash" size="sm" /></button>
                    </div>
                  </div>
                </div>
              @endforeach
            </div>
          @elseif ($product->exists)
            <p class="muted mt-2">No images yet — the category image is shown on the website until you add one.</p>
          @endif
        </div>
      </div>

      {{-- SEO --}}
      <div class="card" data-tab-panel="seo">
        <div class="card-head"><div><h3>Search engine listing</h3><p>Product schema markup is generated automatically.</p></div></div>
        <div class="card-body">
          @include('admin.partials.seo-fields', ['model' => $product, 'base' => 'products/', 'schema' => true])
        </div>
      </div>
    </div>

    {{-- Sidebar --}}
    <div class="stack sticky">
      <div class="card">
        <div class="card-head"><h3>Publishing</h3></div>
        <div class="card-body">
          <div class="field">
            <label for="status">Status</label>
            <select class="select" id="status" name="status">
              @foreach (\App\Models\Product::STATUSES as $k => $label)<option value="{{ $k }}" @selected(old('status', $product->status) === $k)>{{ $label }}</option>@endforeach
            </select>
          </div>
          <div class="field mt-2">
            <label for="published_at">Publish date <span class="opt">— optional, schedule ahead</span></label>
            <input class="input @error('published_at') is-invalid @enderror" id="published_at" type="datetime-local" name="published_at" value="{{ old('published_at', $product->published_at?->format('Y-m-d\TH:i')) }}">
          </div>
          <div class="mt-2">
            @include('admin.partials.status-toggle', ['name' => 'is_featured', 'label' => 'Featured product', 'help' => 'Listed first in the catalogue and on the homepage.', 'checked' => old('is_featured', $product->is_featured)])
          </div>
        </div>
      </div>
      <div class="card">
        <div class="card-head"><h3>Organisation</h3></div>
        <div class="card-body">
          <div class="field">
            <label for="category_id">Category</label>
            <select class="select @error('category_id') is-invalid @enderror" id="category_id" name="category_id">
              <option value="">— Uncategorised —</option>
              @include('admin.partials.category-options', ['selected' => old('category_id', $product->category_id)])
            </select>
            <div class="help">Products in a subcategory also appear on its main category page.</div>
          </div>
          <div class="field mt-2">
            <label for="sport_category_id">Sport</label>
            <select class="select" id="sport_category_id" name="sport_category_id">
              <option value="">— None —</option>
              @foreach ($sports as $s)<option value="{{ $s->id }}" @selected(old('sport_category_id', $product->sport_category_id) == $s->id)>{{ $s->name }}</option>@endforeach
            </select>
          </div>
          <div class="field mt-2">
            <label for="sort_order">Sort order</label>
            <input class="input" id="sort_order" type="number" min="0" name="sort_order" value="{{ old('sort_order', $product->sort_order ?? 0) }}">
            <div class="help">Lower numbers appear first.</div>
          </div>
        </div>
      </div>
      @if ($product->exists)
        <button class="btn btn-danger btn-block" type="submit" form="delete-product"><x-admin.icon name="trash" size="sm" /> Delete product</button>
      @endif
    </div>
  </div>
</form>

@if ($product->exists)
  <form id="delete-product" method="POST" action="{{ route('admin.products.destroy', $product) }}" data-confirm="“{{ $product->name }}” and its uploaded images will be permanently deleted." data-confirm-title="Delete product?">@csrf @method('DELETE')</form>
  @foreach ($product->images as $image)
    <form id="img-alt-{{ $image->id }}" method="POST" action="{{ route('admin.images.update', $image) }}" data-alt-form>@csrf @method('PUT')</form>
    <form id="img-replace-{{ $image->id }}" method="POST" action="{{ route('admin.images.update', $image) }}" enctype="multipart/form-data">@csrf @method('PUT')<input type="hidden" name="alt" value="{{ $image->alt }}"></form>
    <form id="img-primary-{{ $image->id }}" method="POST" action="{{ route('admin.images.primary', $image) }}">@csrf</form>
    <form id="img-delete-{{ $image->id }}" method="POST" action="{{ route('admin.images.destroy', $image) }}" data-confirm="This image will be removed from the product gallery." data-confirm-title="Delete image?">@csrf @method('DELETE')</form>
  @endforeach
@endif
@endsection
