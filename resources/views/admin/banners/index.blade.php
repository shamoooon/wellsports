@extends('admin.layouts.app')
@section('title', 'Hero banners')

@section('content')
<div class="page-head">
  <div><h1>Hero banners</h1><p>The rotating slides at the top of the homepage. Drag to change the order.</p></div>
  <div class="actions"><a class="btn btn-primary" href="{{ route('admin.banners.create') }}"><x-admin.icon name="plus" size="sm" /> Add banner</a></div>
</div>
<div class="card">
  @if ($banners->isEmpty())
    @include('admin.partials.empty', ['icon' => 'flag', 'title' => 'No banners', 'text' => 'Without banners the homepage shows the original default slides.', 'action' => '<a class="btn btn-primary" href="'.route('admin.banners.create').'">Add banner</a>'])
  @else
  <div class="table-wrap"><table class="table">
    <thead><tr><th style="width:44px"></th><th>Slide</th><th>Buttons</th><th>Status</th><th class="actions"><span class="sr-only">Actions</span></th></tr></thead>
    <tbody data-sortable="{{ route('admin.banners.reorder') }}">
      @foreach ($banners as $b)
        <tr data-id="{{ $b->id }}">
          <td><span class="drag" title="Drag to reorder"><x-admin.icon name="grip" size="sm" /></span></td>
          <td><div class="flex">
            @if ($b->image_url)<img class="thumb" style="width:96px;height:56px" src="{{ $b->image_url }}" alt="">@endif
            <div><a class="t-title" href="{{ route('admin.banners.edit', $b) }}">{{ str_replace("\n", ' / ', $b->title_lines) }} <span style="color:var(--brand)">{{ $b->title_accent }}</span></a><div class="t-sub">{{ $b->eyebrow }}</div></div>
          </div></td>
          <td class="muted">{{ collect([$b->primary_label, $b->secondary_label])->filter()->implode(' · ') ?: '—' }}</td>
          <td>{!! $b->is_active ? '<span class="badge tone-green">Active</span>' : '<span class="badge tone-gray">Hidden</span>' !!}</td>
          <td class="actions">
            <a class="btn btn-secondary btn-sm" href="{{ route('admin.banners.edit', $b) }}">Edit</a>
            <form method="POST" action="{{ route('admin.banners.destroy', $b) }}" data-confirm="This slide will be removed from the homepage." data-confirm-title="Delete banner?">@csrf @method('DELETE')<button class="btn btn-ghost btn-icon btn-sm" type="submit" title="Delete"><x-admin.icon name="trash" size="sm" /></button></form>
          </td>
        </tr>
      @endforeach
    </tbody>
  </table></div>
  @endif
</div>
@endsection
