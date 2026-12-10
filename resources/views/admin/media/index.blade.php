@extends('admin.layouts.app')
@section('title', 'Product images')

@section('content')
<div class="page-head">
  <div><h1>Product images</h1><p>Every product image in one place. Edit alt text, replace files or remove images.</p></div>
  @if ($missingAlt)<a class="btn btn-secondary" href="{{ route('admin.media.index', ['filter' => 'missing_alt']) }}"><x-admin.icon name="alert" size="sm" /> {{ $missingAlt }} missing alt text</a>@endif
</div>
<div class="card">
  <form class="toolbar" method="GET">
    <div class="search"><x-admin.icon name="search" size="sm" /><input class="input" type="search" name="q" value="{{ request('q') }}" placeholder="Search alt text or product…"></div>
    <select class="select" name="product" data-autosubmit aria-label="Filter by product">
      <option value="">All products</option>
      @foreach ($products as $p)<option value="{{ $p->id }}" @selected(request('product') == $p->id)>{{ $p->name }}</option>@endforeach
    </select>
    <select class="select" name="filter" data-autosubmit aria-label="Filter">
      <option value="">All images</option>
      <option value="missing_alt" @selected(request('filter') === 'missing_alt')>Missing alt text</option>
    </select>
    @if (request()->hasAny(['q', 'product', 'filter']))<a class="btn btn-ghost btn-sm" href="{{ route('admin.media.index') }}">Reset</a>@endif
  </form>
  <div class="card-body">
    @if ($images->isEmpty())
      @include('admin.partials.empty', ['icon' => 'image', 'title' => 'No images found', 'text' => 'Upload images from a product’s Images tab.'])
    @else
      <div class="gallery-grid">
        @foreach ($images as $image)
          <div class="g-item {{ $image->is_primary ? 'primary' : '' }}">
            <div class="g-img"><img src="{{ $image->url }}" alt="{{ $image->alt }}" loading="lazy">@if ($image->is_primary)<span class="g-flag">Main</span>@endif</div>
            <div class="g-body">
              <form id="alt-{{ $image->id }}" method="POST" action="{{ route('admin.images.update', $image) }}" data-alt-form>
                @csrf @method('PUT')
                <input class="input {{ $image->alt ? '' : 'warn-alt' }}" name="alt" value="{{ $image->alt }}" placeholder="Alt text" aria-label="Alt text">
              </form>
              <div class="g-meta truncate"><a class="link" href="{{ route('admin.products.edit', $image->product_id) }}#images">{{ $image->product?->name }}</a></div>
              <div class="g-acts">
                <button class="btn btn-secondary btn-xs" type="submit" form="alt-{{ $image->id }}">Save</button>
                <form method="POST" action="{{ route('admin.images.update', $image) }}" enctype="multipart/form-data">
                  @csrf @method('PUT')<input type="hidden" name="alt" value="{{ $image->alt }}">
                  <label class="btn btn-ghost btn-xs file-btn">Replace<input type="file" name="file" accept="image/*" data-autosubmit></label>
                </form>
                <form method="POST" action="{{ route('admin.images.destroy', $image) }}" data-confirm="Remove this image from “{{ $image->product?->name }}”?" data-confirm-title="Delete image?">
                  @csrf @method('DELETE')<button class="btn btn-ghost btn-xs" type="submit" style="color:var(--red)" title="Delete"><x-admin.icon name="trash" size="sm" /></button>
                </form>
              </div>
            </div>
          </div>
        @endforeach
      </div>
    @endif
  </div>
  {{ $images->links() }}
</div>
@endsection
