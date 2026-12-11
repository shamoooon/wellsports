@extends('admin.layouts.app')
@section('title', 'Kit groups')

@section('content')
<div class="page-head">
  <div><h1>Kit groups</h1><p>Section headings in the kit builder’s “Choose your kit” step (e.g. <b>Playing kit</b>, <b>Training wear</b>). Drag to reorder.</p></div>
  <div class="actions">
    <a class="btn btn-secondary" href="{{ route('kit-builder') }}" target="_blank" rel="noopener"><x-admin.icon name="external" size="sm" /> View builder</a>
    <a class="btn btn-primary" href="{{ route('admin.kit-builder.groups.create') }}"><x-admin.icon name="plus" size="sm" /> Add group</a>
  </div>
</div>
<div class="card">
  @if ($groups->isEmpty())
    @include('admin.partials.empty', ['icon' => 'layers', 'title' => 'No kit groups yet', 'action' => '<a class="btn btn-primary" href="'.route('admin.kit-builder.groups.create').'">Add group</a>'])
  @else
  <div class="table-wrap"><table class="table">
    <thead><tr><th style="width:44px"></th><th>Group</th><th>Kit options</th><th>Status</th><th class="actions"><span class="sr-only">Actions</span></th></tr></thead>
    <tbody data-sortable="{{ route('admin.kit-builder.groups.reorder') }}">
      @foreach ($groups as $group)
        <tr data-id="{{ $group->id }}">
          <td><span class="drag" title="Drag to reorder"><x-admin.icon name="grip" size="sm" /></span></td>
          <td><a class="t-title" href="{{ route('admin.kit-builder.groups.edit', $group) }}">{{ $group->name }}</a>@if ($group->description)<div class="muted truncate" style="max-width:520px">{{ $group->description }}</div>@endif</td>
          <td><a class="link" href="{{ route('admin.kit-builder.options.index', ['group' => $group->id]) }}">{{ $group->active_count }} active</a> <span class="muted">/ {{ $group->options_count }}</span></td>
          <td>{!! $group->is_active ? '<span class="badge tone-green">Visible</span>' : '<span class="badge tone-gray">Hidden</span>' !!}</td>
          <td class="actions">
            <a class="btn btn-secondary btn-sm" href="{{ route('admin.kit-builder.groups.edit', $group) }}">Edit</a>
            <form method="POST" action="{{ route('admin.kit-builder.groups.destroy', $group) }}" data-confirm="Delete “{{ $group->name }}”? Groups that still contain kit options cannot be deleted." data-confirm-title="Delete kit group?">@csrf @method('DELETE')<button class="btn btn-ghost btn-icon btn-sm" type="submit" title="Delete"><x-admin.icon name="trash" size="sm" /></button></form>
          </td>
        </tr>
      @endforeach
    </tbody>
  </table></div>
  @endif
</div>
@endsection
