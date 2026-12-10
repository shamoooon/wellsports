@extends('admin.layouts.app')
@section('title', 'Products')

@section('content')
@php
  $sortLink = function ($col, $label) {
      $dir = request('sort') === $col && request('dir') === 'asc' ? 'desc' : 'asc';
      return '<a href="'.e(request()->fullUrlWithQuery(['sort' => $col, 'dir' => $dir])).'">'.e($label).(request('sort') === $col ? (request('dir') === 'asc' ? ' ↑' : ' ↓') : '').'</a>';
  };
@endphp
<div class="page-head">
  <div><h1>Products</h1><p>Everything published here appears on the website catalogue, category pages and sport pages.</p></div>
  <div class="actions">
    <a class="btn btn-secondary" href="{{ route('products.index') }}" target="_blank" rel="noopener"><x-admin.icon name="external" size="sm" /> View catalogue</a>
    <a class="btn btn-primary" href="{{ route('admin.products.create') }}"><x-admin.icon name="plus" size="sm" /> Add product</a>
  </div>
</div>

<div class="card" data-bulk>
  <form class="toolbar" method="GET">
    <div class="seg">
      <a class="{{ !request('status') ? 'on' : '' }}" href="{{ request()->fullUrlWithQuery(['status' => null, 'page' => null]) }}">All <span class="n">{{ $counts['all'] }}</span></a>
      <a class="{{ request('status') === 'published' ? 'on' : '' }}" href="{{ request()->fullUrlWithQuery(['status' => 'published', 'page' => null]) }}">Published <span class="n">{{ $counts['published'] }}</span></a>
      <a class="{{ request('status') === 'draft' ? 'on' : '' }}" href="{{ request()->fullUrlWithQuery(['status' => 'draft', 'page' => null]) }}">Draft <span class="n">{{ $counts['draft'] }}</span></a>
    </div>
    @if (request('status'))<input type="hidden" name="status" value="{{ request('status') }}">@endif
    <div class="search"><x-admin.icon name="search" size="sm" /><input class="input" type="search" name="q" value="{{ request('q') }}" placeholder="Search name, SKU…"></div>
    <select class="select" name="category" data-autosubmit aria-label="Filter by category">
      <option value="">All categories</option>
      @foreach ($categories as $c)<option value="{{ $c->id }}" @selected(request('category') == $c->id)>{{ $c->name }}</option>@endforeach
    </select>
    <label class="check"><input type="checkbox" name="featured" value="1" data-autosubmit @checked(request('featured') === '1')> Featured only</label>
    <button class="btn btn-secondary btn-sm" type="submit">Apply</button>
    @if (request()->hasAny(['q', 'category', 'featured', 'status']))<a class="btn btn-ghost btn-sm" href="{{ route('admin.products.index') }}">Reset</a>@endif
  </form>

  <form id="bulk-form" method="POST" action="{{ route('admin.products.bulk') }}" data-confirm="Apply this action to the selected products?" data-confirm-label="Apply" data-confirm-tone="neutral">
    @csrf
    <div class="bulkbar">
      <b><span data-bulk-count>0</span> selected</b>
      <select class="select" name="action" style="width:auto;height:32px" required aria-label="Bulk action">
        <option value="publish">Publish</option>
        <option value="unpublish">Unpublish (draft)</option>
        <option value="feature">Mark featured</option>
        <option value="unfeature">Remove featured</option>
        <option value="delete">Delete</option>
      </select>
      <button class="btn btn-primary btn-sm" type="submit">Apply</button>
      <button class="btn btn-ghost btn-sm" type="button" data-bulk-clear>Clear</button>
    </div>
  </form>

  @if ($products->isEmpty())
    @include('admin.partials.empty', ['icon' => 'box', 'title' => request()->hasAny(['q','category','status','featured']) ? 'No products match your filters' : 'No products yet', 'text' => 'Add your first product to show it on the website.', 'action' => '<a class="btn btn-primary" href="'.route('admin.products.create').'">Add product</a>'])
  @else
    <div class="table-wrap">
      <table class="table">
        <thead><tr>
          <th class="chk"><input class="cb" type="checkbox" data-bulk-all aria-label="Select all"></th>
          <th>{!! $sortLink('name', 'Product') !!}</th>
          <th>Category</th>
          <th>{!! $sortLink('price', 'Price') !!}</th>
          <th>MOQ</th>
          <th>Status</th>
          <th>Inquiries</th>
          <th>{!! $sortLink('updated_at', 'Updated') !!}</th>
          <th class="actions"><span class="sr-only">Actions</span></th>
        </tr></thead>
        <tbody>
        @foreach ($products as $product)
          <tr>
            <td class="chk"><input class="cb" type="checkbox" name="ids[]" value="{{ $product->id }}" form="bulk-form" data-bulk-item aria-label="Select {{ $product->name }}"></td>
            <td>
              <div class="flex">
                @if ($product->image_url)<img class="thumb" src="{{ $product->image_url }}" alt="">@else<span class="thumb-ph"><x-admin.icon name="image" size="sm" /></span>@endif
                <div class="grow">
                  <a class="t-title" href="{{ route('admin.products.edit', $product) }}">{{ $product->name }}</a>
                  @if ($product->is_featured)<span class="badge plain tone-amber" style="height:18px;font-size:11px">★ Featured</span>@endif
                  <div class="t-sub">{{ $product->sku ?: '/products/'.$product->slug }} · {{ $product->images->count() }} {{ \Illuminate\Support\Str::plural('image', $product->images->count()) }}</div>
                </div>
              </div>
            </td>
            <td>{{ $product->category?->name ?? '—' }}</td>
            <td class="nowrap">{{ $product->formattedPrice() ?? '—' }}</td>
            <td>{{ $product->moq ?? '—' }}</td>
            <td>
              @if ($product->isPublished())<span class="badge tone-green">Published</span>
              @elseif ($product->status === 'published')<span class="badge tone-blue">Scheduled</span>
              @else<span class="badge tone-gray">Draft</span>@endif
            </td>
            <td>{{ $product->enquiries_count }}</td>
            <td class="muted nowrap">{{ $product->updated_at->diffForHumans() }}</td>
            <td class="actions">
              @if ($product->isPublished())<a class="btn btn-ghost btn-icon btn-sm" href="{{ $product->url }}" target="_blank" rel="noopener" title="View on website"><x-admin.icon name="eye" size="sm" /></a>@endif
              <a class="btn btn-secondary btn-sm" href="{{ route('admin.products.edit', $product) }}">Edit</a>
              <form method="POST" action="{{ route('admin.products.destroy', $product) }}" data-confirm="“{{ $product->name }}” and its uploaded images will be permanently deleted." data-confirm-title="Delete product?">
                @csrf @method('DELETE')
                <button class="btn btn-ghost btn-icon btn-sm" type="submit" title="Delete"><x-admin.icon name="trash" size="sm" /></button>
              </form>
            </td>
          </tr>
        @endforeach
        </tbody>
      </table>
    </div>
    {{ $products->links() }}
  @endif
</div>
@endsection
