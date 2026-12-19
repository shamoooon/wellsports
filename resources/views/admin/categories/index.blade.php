@extends('admin.layouts.app')
@section('title', 'Categories')

@section('content')
<div class="page-head">
  <div><h1>Product categories</h1><p>Shown in the “Beyond match day” section on the homepage and as category pages. Drag rows to reorder; subcategories move with their main category.</p></div>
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
      <table class="table cat-tree" @unless ($filtered) data-sortable="{{ route('admin.categories.reorder') }}" @endunless>
        <thead><tr><th style="width:44px"></th><th style="width:44px">#</th><th>Category</th><th>Products</th><th>Homepage</th><th>Status</th><th class="actions"><span class="sr-only">Actions</span></th></tr></thead>
        @if ($filtered)
          <tbody>
            @foreach ($categories as $category)
              @include('admin.categories.row', ['position' => null, 'sortable' => false, 'nested' => false])
            @endforeach
          </tbody>
        @else
          {{-- Each main category is its own tbody so it drags together with its subcategories. --}}
          @foreach ($categories as $category)
            <tbody data-id="{{ $category->id }}" data-sortable="{{ route('admin.categories.reorder') }}" data-sortable-items=".sub-row">
              @include('admin.categories.row', ['position' => $loop->iteration, 'sortable' => true, 'nested' => false])
              @foreach ($category->children as $child)
                @include('admin.categories.row', ['category' => $child, 'position' => null, 'sortable' => true, 'nested' => true])
              @endforeach
            </tbody>
          @endforeach
        @endif
      </table>
    </div>
  @endif
</div>
@endsection
