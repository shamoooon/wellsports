@extends('admin.layouts.app')
@section('title', 'Categories')

@section('content')
<div class="page-head">
  <div><h1>Product categories</h1><p>Shown in the “Beyond match day” section on the homepage and as category pages. Drag rows to reorder.</p></div>
  <div class="actions"><a class="btn btn-primary" href="{{ route('admin.categories.create') }}"><x-admin.icon name="plus" size="sm" /> Add category</a></div>
</div>

<div class="card">
  <form class="toolbar" method="GET">
    <div class="search"><x-admin.icon name="search" size="sm" /><input class="input" type="search" name="q" value="{{ request('q') }}" placeholder="Search categories…"></div>
    <select class="select" name="status" data-autosubmit aria-label="Filter by status">
      <option value="">All statuses</option>
      <option value="active" @selected(request('status') === 'active')>Visible</option>
      <option value="hidden" @selected(request('status') === 'hidden')>Hidden</option>
    </select>
    @if (request()->hasAny(['q', 'status']))<a class="btn btn-ghost btn-sm" href="{{ route('admin.categories.index') }}">Reset</a>@endif
  </form>
  @if ($categories->isEmpty())
    @include('admin.partials.empty', ['icon' => 'folder', 'title' => 'No categories found', 'action' => '<a class="btn btn-primary" href="'.route('admin.categories.create').'">Add category</a>'])
  @else
    <div class="table-wrap">
      <table class="table">
        <thead><tr><th style="width:44px"></th><th style="width:44px">#</th><th>Category</th><th>Products</th><th>Homepage</th><th>Status</th><th class="actions"><span class="sr-only">Actions</span></th></tr></thead>
        <tbody @unless (request()->hasAny(['q', 'status'])) data-sortable="{{ route('admin.categories.reorder') }}" @endunless>
          @foreach ($categories as $category)
            <tr data-id="{{ $category->id }}">
              <td><span class="drag" title="Drag to reorder"><x-admin.icon name="grip" size="sm" /></span></td>
              <td class="muted" data-position>{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</td>
              <td>
                <div class="flex">
                  @if ($category->image_url)<img class="thumb" src="{{ $category->image_url }}" alt="">@else<span class="thumb-ph"><x-admin.icon name="image" size="sm" /></span>@endif
                  <div><a class="t-title" href="{{ route('admin.categories.edit', $category) }}">{{ $category->name }}</a><div class="t-sub">{{ $category->tag ?: '/categories/'.$category->slug }}</div></div>
                </div>
              </td>
              <td><a class="link" href="{{ route('admin.products.index', ['category' => $category->id]) }}">{{ $category->published_count }} live</a> <span class="muted">/ {{ $category->products_count }}</span></td>
              <td>{!! $category->show_on_home ? '<span class="badge tone-blue">Shown</span>' : '<span class="badge tone-gray">Not shown</span>' !!}</td>
              <td>{!! $category->is_active ? '<span class="badge tone-green">Visible</span>' : '<span class="badge tone-gray">Hidden</span>' !!}</td>
              <td class="actions">
                @if ($category->is_active)<a class="btn btn-ghost btn-icon btn-sm" href="{{ $category->url }}" target="_blank" rel="noopener" title="View on website"><x-admin.icon name="eye" size="sm" /></a>@endif
                <a class="btn btn-secondary btn-sm" href="{{ route('admin.categories.edit', $category) }}">Edit</a>
                <form method="POST" action="{{ route('admin.categories.destroy', $category) }}" data-confirm="Delete “{{ $category->name }}”? Its {{ $category->products_count }} product(s) will be kept but become uncategorised." data-confirm-title="Delete category?">
                  @csrf @method('DELETE')<button class="btn btn-ghost btn-icon btn-sm" type="submit" title="Delete"><x-admin.icon name="trash" size="sm" /></button>
                </form>
              </td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>
  @endif
</div>
@endsection
