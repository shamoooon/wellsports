@extends('admin.layouts.app')
@section('title', 'Kit options')

@section('content')
@php($filtered = request()->hasAny(['q', 'group', 'sport', 'status']))
<div class="page-head">
  <div><h1>Kit options</h1><p>The selectable kit cards in the builder — image, badge, name, tagline and Kids / Adult “from” prices. Each card can be limited to certain sports. Drag rows to reorder.</p></div>
  <div class="actions">
    <a class="btn btn-secondary" href="{{ route('kit-builder', ['mode' => 'design']) }}" target="_blank" rel="noopener"><x-admin.icon name="external" size="sm" /> View builder</a>
    <a class="btn btn-primary" href="{{ route('admin.kit-builder.options.create', array_filter(['group' => request('group')])) }}"><x-admin.icon name="plus" size="sm" /> Add kit option</a>
  </div>
</div>

@if ($groups->isEmpty())
  <div class="alert"><x-admin.icon name="alert" /><div>Create a <a class="link" href="{{ route('admin.kit-builder.groups.create') }}">kit group</a> (e.g. “Playing kit”) before adding kit options.</div></div>
@endif

<div class="card">
  <form class="toolbar" method="GET">
    <div class="search"><x-admin.icon name="search" size="sm" /><input class="input" type="search" name="q" value="{{ request('q') }}" placeholder="Search kit options…"></div>
    <select class="select" name="group" data-autosubmit aria-label="Filter by group">
      <option value="">All groups</option>
      @foreach ($groups as $g)<option value="{{ $g->id }}" @selected((int) request('group') === $g->id)>{{ $g->name }}</option>@endforeach
    </select>
    <select class="select" name="sport" data-autosubmit aria-label="Filter by sport">
      <option value="">All sports</option>
      @foreach ($sports as $s)<option value="{{ $s->id }}" @selected((int) request('sport') === $s->id)>{{ $s->name }}</option>@endforeach
    </select>
    <select class="select" name="status" data-autosubmit aria-label="Filter by status">
      <option value="">All statuses</option>
      <option value="active" @selected(request('status') === 'active')>Visible</option>
      <option value="hidden" @selected(request('status') === 'hidden')>Hidden</option>
    </select>
    @if ($filtered)<a class="btn btn-ghost btn-sm" href="{{ route('admin.kit-builder.options.index') }}">Reset</a>@endif
  </form>
  @if ($options->isEmpty())
    @include('admin.partials.empty', ['icon' => 'box', 'title' => $filtered ? 'No kit options match' : 'No kit options yet', 'action' => $groups->isNotEmpty() ? '<a class="btn btn-primary" href="'.route('admin.kit-builder.options.create').'">Add kit option</a>' : ''])
  @else
  <div class="table-wrap"><table class="table">
    <thead><tr><th style="width:44px"></th><th>Kit option</th><th>Group</th><th>Sports</th><th class="text-right">Kids from</th><th class="text-right">Adult from</th><th>Status</th><th class="actions"><span class="sr-only">Actions</span></th></tr></thead>
    <tbody @unless (request()->hasAny(['q', 'sport', 'status'])) data-sortable="{{ route('admin.kit-builder.options.reorder') }}" @endunless>
      @foreach ($options as $option)
        <tr data-id="{{ $option->id }}">
          <td><span class="drag" title="Drag to reorder"><x-admin.icon name="grip" size="sm" /></span></td>
          <td><div class="flex">
            @if ($option->image_url)<img class="thumb" src="{{ $option->image_url }}" alt="" style="object-fit:contain;background:#eceef8">@else<span class="thumb-ph"><x-admin.icon name="image" size="sm" /></span>@endif
            <div>
              <a class="t-title" href="{{ route('admin.kit-builder.options.edit', $option) }}" @if ($option->isEco()) style="color:{{ config('wellsports.kit_builder.eco_color') }}" @endif>{{ $option->name }}</a>
              <div class="muted">{{ collect([$option->tagline, $option->badge])->filter()->implode(' · ') ?: '—' }}@if ($option->min_quantity) · min {{ $option->min_quantity }}@endif</div>
            </div>
          </div></td>
          <td>{{ $option->group?->name }}</td>
          <td>@if ($option->sports->isEmpty())<span class="badge tone-blue">All sports</span>@else{{ $option->sports->pluck('name')->implode(', ') }}@endif</td>
          <td class="text-right">{{ \App\Models\KitOption::money($option->kids_price) ?? '—' }}</td>
          <td class="text-right">{{ \App\Models\KitOption::money($option->adult_price) ?? '—' }}</td>
          <td>{!! $option->is_active ? '<span class="badge tone-green">Visible</span>' : '<span class="badge tone-gray">Hidden</span>' !!}</td>
          <td class="actions">
            <a class="btn btn-secondary btn-sm" href="{{ route('admin.kit-builder.options.edit', $option) }}">Edit</a>
            <form method="POST" action="{{ route('admin.kit-builder.options.duplicate', $option) }}">@csrf<button class="btn btn-ghost btn-icon btn-sm" type="submit" title="Duplicate"><x-admin.icon name="copy" size="sm" /></button></form>
            <form method="POST" action="{{ route('admin.kit-builder.options.destroy', $option) }}" data-confirm="Delete “{{ $option->name }}”? Past requests keep their copy of this kit." data-confirm-title="Delete kit option?">@csrf @method('DELETE')<button class="btn btn-ghost btn-icon btn-sm" type="submit" title="Delete"><x-admin.icon name="trash" size="sm" /></button></form>
          </td>
        </tr>
      @endforeach
    </tbody>
  </table></div>
  @endif
</div>
@endsection
