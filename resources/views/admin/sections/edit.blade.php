@extends('admin.layouts.app')
@section('title', $section['title'])


@section('content')
@php($val = fn ($key) => config('wellsports.'.$key))
<div class="crumb"><a href="{{ route('admin.sections.index') }}">Homepage sections</a> <x-admin.icon name="chevron-right" size="sm" /> {{ $section['title'] }}</div>
<div class="page-head">
  <div><h1>{{ $section['title'] }}</h1><p>{{ $section['description'] }}</p></div>
  <div class="actions">
    <a class="btn btn-secondary" href="{{ route('home') }}" target="_blank" rel="noopener"><x-admin.icon name="external" size="sm" /> View homepage</a>
    <button class="btn btn-primary" type="submit" form="section-form"><x-admin.icon name="check" size="sm" /> Save section</button>
  </div>
</div>

<form id="section-form" method="POST" enctype="multipart/form-data" action="{{ route('admin.sections.update', $key) }}" style="max-width:1000px">
  @csrf @method('PUT')
  <div class="card"><div class="card-body"><div class="form-grid">
  @foreach ($section['fields'] as $field)
    @php($name = \App\Http\Controllers\Admin\SectionController::inputName($field['key']))
    @php($value = $val($field['key']))
    @switch($field['type'])
      @case('text')
        <div class="field {{ empty($field['half']) ? 'full' : '' }}">
          <label for="{{ $name }}">{{ $field['label'] }}</label>
          <input class="input @error($name) is-invalid @enderror" id="{{ $name }}" name="{{ $name }}" value="{{ old($name, $value) }}">
          @isset($field['help'])<div class="help">{{ $field['help'] }}</div>@endisset
          @error($name)<div class="error">{{ $message }}</div>@enderror
        </div>
        @break
      @case('textarea')
        <div class="field full">
          <label for="{{ $name }}">{{ $field['label'] }}</label>
          <textarea class="textarea" id="{{ $name }}" name="{{ $name }}" rows="{{ $field['rows'] ?? 3 }}">{{ old($name, $value) }}</textarea>
          @isset($field['help'])<div class="help">{{ $field['help'] }}</div>@endisset
          @error($name)<div class="error">{{ $message }}</div>@enderror
        </div>
        @break
      @case('lines')
        <div class="field full">
          <label for="{{ $name }}">{{ $field['label'] }}</label>
          <textarea class="textarea" id="{{ $name }}" name="{{ $name }}" rows="{{ $field['rows'] ?? 4 }}">{{ old($name, implode("\n", (array) $value)) }}</textarea>
          @isset($field['help'])<div class="help">{{ $field['help'] }}</div>@endisset
        </div>
        @break
      @case('image')
        <div class="field full" data-file-wrap>
          <label>{{ $field['label'] }}</label>
          <div class="img-input">
            <div class="preview wide" id="pv-{{ $name }}">@if ($value)<img src="{{ media_url($value) }}" alt="">@else<x-admin.icon name="image" size="lg" />@endif</div>
            <div>
              <input type="hidden" name="{{ $name }}" value="{{ $value }}">
              <label class="btn btn-secondary btn-sm file-btn"><x-admin.icon name="upload" size="sm" /> {{ $value ? 'Replace' : 'Upload' }}<input type="file" name="{{ $name }}__file" accept="image/*" data-preview="#pv-{{ $name }}"></label>
              <div class="help" data-file-name>{{ $field['help'] ?? 'JPG, PNG or WebP up to 5 MB.' }}</div>
              @if ($value)<label class="check mt-1"><input type="checkbox" name="{{ $name }}__remove" value="1"> Remove image</label>@endif
              @error($name.'__file')<div class="error">{{ $message }}</div>@enderror
            </div>
          </div>
        </div>
        @break
      @case('group')
        <fieldset class="full">
          <div class="section-title">{{ $field['label'] }}</div>
          <div class="form-grid">
            @foreach ($field['fields'] as $sub)
              @php($subName = $name.'['.$sub['name'].']')
              <div class="field">
                <label for="{{ $name }}-{{ $sub['name'] }}">{{ $sub['label'] }}</label>
                <input class="input @error($name.'.'.$sub['name']) is-invalid @enderror" id="{{ $name }}-{{ $sub['name'] }}" name="{{ $subName }}" type="{{ $sub['type'] === 'number' ? 'number' : 'text' }}" @if ($sub['type'] === 'number') min="0" @endif value="{{ old($name.'.'.$sub['name'], $value[$sub['name']] ?? '') }}" required>
                @error($name.'.'.$sub['name'])<div class="error">{{ $message }}</div>@enderror
              </div>
            @endforeach
          </div>
        </fieldset>
        @break
      @case('repeater')
        @php($rows = old($name, $value ?? []))
        <fieldset class="full">
          <div class="section-title">{{ $field['label'] }}</div>
          <div class="repeater" data-repeater data-max="{{ $field['max'] ?? 20 }}" data-next="{{ count($rows) }}">
            <div data-repeater-list>
              @foreach (array_values((array) $rows) as $i => $row)
                @include('admin.sections.repeater-row', ['field' => $field, 'name' => $name, 'i' => $i, 'row' => $row])
              @endforeach
            </div>
            @empty($field['fixed'])
              <template>@include('admin.sections.repeater-row', ['field' => $field, 'name' => $name, 'i' => '__INDEX__', 'row' => []])</template>
              <button class="btn btn-secondary btn-sm r-add" type="button" data-repeater-add><x-admin.icon name="plus" size="sm" /> Add item</button>
            @endempty
          </div>
        </fieldset>
        @break
    @endswitch
  @endforeach
  </div></div>
  <div class="card-foot"><a class="btn btn-secondary" href="{{ route('admin.sections.index') }}">Back</a><button class="btn btn-primary" type="submit">Save section</button></div>
  </div>
</form>
@endsection
