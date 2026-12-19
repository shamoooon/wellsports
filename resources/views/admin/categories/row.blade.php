{{-- One category row. Expects: $category, $position (null = not numbered), $sortable, $nested --}}
@php
  $subCount = $category->children->count();
  $deleteNote = $category->parent
      ? "Its {$category->products_count} product(s) will move to “{$category->parent->name}”."
      : "Its {$category->products_count} product(s) will be kept but become uncategorised."
          .($subCount ? " Its {$subCount} subcategories will become main categories." : '');
@endphp
<tr data-id="{{ $category->id }}" class="{{ $nested ? 'sub-row' : '' }}">
  <td>@if ($sortable)<span class="drag" title="Drag to reorder"><x-admin.icon name="grip" size="sm" /></span>@endif</td>
  <td class="muted" @if ($position) data-position @endif>{{ $position ? str_pad($position, 2, '0', STR_PAD_LEFT) : '' }}</td>
  <td>
    <div class="flex">
      @if ($category->image_url)<img class="thumb" src="{{ $category->image_url }}" alt="">@else<span class="thumb-ph"><x-admin.icon name="image" size="sm" /></span>@endif
      <div>
        <a class="t-title" href="{{ route('admin.categories.edit', $category) }}">{{ $category->name }}</a>
        <div class="t-sub">{{ ! $nested && $category->parent ? 'In '.$category->parent->name : ($category->tag ?: '/categories/'.$category->slug) }}</div>
      </div>
    </div>
  </td>
  <td><a class="link" href="{{ route('admin.products.index', ['category' => $category->id]) }}">{{ $category->published_count + $category->children->sum('published_count') }} live</a> <span class="muted">/ {{ $category->products_count + $category->children->sum('products_count') }}</span></td>
  <td>
    @if ($category->parent_id)<span class="muted">Subcategory</span>
    @elseif ($category->show_on_home)<span class="badge tone-blue">Shown</span>
    @else<span class="badge tone-gray">Not shown</span>@endif
  </td>
  <td>
    @if ($category->isVisible())<span class="badge tone-green">Visible</span>
    @elseif ($category->is_active)<span class="badge tone-gray">Hidden by parent</span>
    @else<span class="badge tone-gray">Hidden</span>@endif
  </td>
  <td class="actions">
    @if ($category->isVisible())<a class="btn btn-ghost btn-icon btn-sm" href="{{ $category->url }}" target="_blank" rel="noopener" title="View on website"><x-admin.icon name="eye" size="sm" /></a>@endif
    @unless ($category->parent_id)<a class="btn btn-ghost btn-sm" href="{{ route('admin.categories.create', ['parent' => $category->id]) }}"><x-admin.icon name="plus" size="sm" /> Subcategory</a>@endunless
    <a class="btn btn-secondary btn-sm" href="{{ route('admin.categories.edit', $category) }}">Edit</a>
    <form method="POST" action="{{ route('admin.categories.destroy', $category) }}" data-confirm="Delete “{{ $category->name }}”? {{ $deleteNote }}" data-confirm-title="Delete {{ $category->parent_id ? 'subcategory' : 'category' }}?">
      @csrf @method('DELETE')<button class="btn btn-ghost btn-icon btn-sm" type="submit" title="Delete"><x-admin.icon name="trash" size="sm" /></button>
    </form>
  </td>
</tr>
