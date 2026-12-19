@extends('admin.layouts.app')
@section('title', $group->exists ? 'Edit '.$group->name : 'New kit group')

@section('content')
<div class="crumb"><a href="{{ route('admin.kit-builder.groups.index') }}">Kit groups</a> <x-admin.icon name="chevron-right" size="sm" /> {{ $group->exists ? $group->name : 'New group' }}</div>
<div class="page-head">
  <h1>{{ $group->exists ? $group->name : 'New kit group' }}</h1>
  <div class="actions"><button class="btn btn-primary" type="submit" form="group-form"><x-admin.icon name="check" size="sm" /> Save</button></div>
</div>
<form id="group-form" method="POST" action="{{ $group->exists ? route('admin.kit-builder.groups.update', $group) : route('admin.kit-builder.groups.store') }}">
  @csrf @if ($group->exists) @method('PUT') @endif
  <div class="grid g-main">
    <div class="card"><div class="card-head"><h3>Details</h3></div><div class="card-body"><div class="form-grid">
      <div class="field">
        <label for="name">Heading <span class="req">*</span></label>
        <input class="input @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name', $group->name) }}" required maxlength="120" placeholder="Playing kit">
        <div class="help">Shown in capitals above the group’s kit cards.</div>
        @error('name')<div class="error">{{ $message }}</div>@enderror
      </div>
      <div class="field">
        <label for="slug">Key</label>
        <input class="input @error('slug') is-invalid @enderror" id="slug" name="slug" value="{{ old('slug', $group->slug) }}" data-slug-from="#name" placeholder="auto-generated">
        @error('slug')<div class="error">{{ $message }}</div>@enderror
      </div>
      <div class="field full">
        <label for="description">Description</label>
        <textarea class="textarea" id="description" name="description" rows="2" maxlength="500" placeholder="Includes shirt numbers, names, unlimited sponsors and unlimited logos.">{{ old('description', $group->description) }}</textarea>
        <div class="help">The line of text under the heading.</div>
      </div>
    </div></div></div>
    <div class="stack sticky">
      <div class="card"><div class="card-head"><h3>Visibility</h3></div><div class="card-body">
        @include('admin.partials.status-toggle', ['name' => 'is_active', 'label' => 'Show in the kit builder', 'checked' => old('is_active', $group->is_active)])
      </div></div>
      @if ($group->exists)
        <div class="card"><div class="card-body"><a class="btn btn-secondary btn-block" href="{{ route('admin.kit-builder.options.index', ['group' => $group->id]) }}">Manage this group’s kit options</a></div></div>
      @endif
    </div>
  </div>
</form>
@endsection
