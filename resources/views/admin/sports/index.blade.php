@extends('admin.layouts.app')
@section('title', 'Sports')

@section('content')
<div class="page-head">
  <div><h1>Sports</h1><p>The “Find your sport” tiles on the homepage and the Collection menu. Each sport has its own product page. Drag to reorder.</p></div>
  <div class="actions"><a class="btn btn-primary" href="{{ route('admin.sports.create') }}"><x-admin.icon name="plus" size="sm" /> Add sport</a></div>
</div>
<div class="card">
  @if ($sports->isEmpty())
    @include('admin.partials.empty', ['icon' => 'trophy', 'title' => 'No sports yet', 'action' => '<a class="btn btn-primary" href="'.route('admin.sports.create').'">Add sport</a>'])
  @else
  <div class="table-wrap"><table class="table">
    <thead><tr><th style="width:44px"></th><th style="width:44px">#</th><th>Sport</th><th>Products</th><th>Card links to</th><th>Status</th><th class="actions"><span class="sr-only">Actions</span></th></tr></thead>
    <tbody data-sortable="{{ route('admin.sports.reorder') }}">
      @foreach ($sports as $sport)
        <tr data-id="{{ $sport->id }}">
          <td><span class="drag" title="Drag to reorder"><x-admin.icon name="grip" size="sm" /></span></td>
          <td class="muted" data-position>{{ $sport->number }}</td>
          <td><div class="flex">
            @if ($sport->image_url)<img class="thumb" src="{{ $sport->image_url }}" alt="">@else<span class="thumb-ph"><x-admin.icon name="image" size="sm" /></span>@endif
            <a class="t-title" href="{{ route('admin.sports.edit', $sport) }}">{{ $sport->name }}</a>
          </div></td>
          <td>{{ $sport->products_count }}</td>
          <td class="mono muted">{{ \Illuminate\Support\Str::after($sport->link(), url('/')) ?: '/' }}</td>
          <td>{!! $sport->is_active ? '<span class="badge tone-green">Visible</span>' : '<span class="badge tone-gray">Hidden</span>' !!}</td>
          <td class="actions">
            <a class="btn btn-secondary btn-sm" href="{{ route('admin.sports.edit', $sport) }}">Edit</a>
            <form method="POST" action="{{ route('admin.sports.destroy', $sport) }}" data-confirm="Delete “{{ $sport->name }}”? Products linked to it are kept." data-confirm-title="Delete sport?">@csrf @method('DELETE')<button class="btn btn-ghost btn-icon btn-sm" type="submit" title="Delete"><x-admin.icon name="trash" size="sm" /></button></form>
          </td>
        </tr>
      @endforeach
    </tbody>
  </table></div>
  @endif
</div>
@endsection
