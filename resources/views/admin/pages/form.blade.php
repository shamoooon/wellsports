@extends('admin.layouts.app')
@section('title', $page->exists ? 'Edit '.$page->title : 'New page')

@section('content')
<div class="crumb"><a href="{{ route('admin.pages.index') }}">Pages</a> <x-admin.icon name="chevron-right" size="sm" /> {{ $page->exists ? $page->title : 'New page' }}</div>
<div class="page-head"><h1>{{ $page->exists ? $page->title : 'New page' }}</h1>
  <div class="actions">
    @if ($page->exists && $page->status === 'published')<a class="btn btn-secondary" href="{{ $page->url }}" target="_blank" rel="noopener"><x-admin.icon name="external" size="sm" /> View live</a>@endif
    <button class="btn btn-primary" type="submit" form="page-form"><x-admin.icon name="check" size="sm" /> Save page</button>
  </div></div>
<form id="page-form" method="POST" action="{{ $page->exists ? route('admin.pages.update', $page) : route('admin.pages.store') }}">
  @csrf @if ($page->exists) @method('PUT') @endif
  <div class="grid g-main">
    <div class="stack">
      <div class="card"><div class="card-body"><div class="form-grid">
        <div class="field"><label for="title">Title <span class="req">*</span></label><input class="input @error('title') is-invalid @enderror" id="title" name="title" value="{{ old('title', $page->title) }}" required>@error('title')<div class="error">{{ $message }}</div>@enderror</div>
        <div class="field"><label for="slug">URL slug</label><div class="input-group"><span class="addon">/pages/</span><input class="input @error('slug') is-invalid @enderror" id="slug" name="slug" value="{{ old('slug', $page->slug) }}" data-slug-from="#title"></div>
          <div class="help">Use <code>privacy-policy</code>, <code>terms</code> or <code>size-guide</code> to link it from the footer / size guide strip.</div>@error('slug')<div class="error">{{ $message }}</div>@enderror</div>
        <div class="field full"><label for="excerpt">Intro</label><textarea class="textarea" id="excerpt" name="excerpt" rows="2" maxlength="500">{{ old('excerpt', $page->excerpt) }}</textarea></div>
        <div class="field full"><label for="content">Content</label><textarea class="textarea tall" id="content" name="content">{{ old('content', $page->content) }}</textarea>
          <div class="help">Markdown supported — headings (<code>##</code>), lists, links, tables and <code>**bold**</code>.</div></div>
      </div></div></div>
      <div class="card"><div class="card-head"><h3>SEO</h3></div><div class="card-body">@include('admin.partials.seo-fields', ['model' => $page, 'base' => 'pages/', 'schema' => true])</div></div>
    </div>
    <div class="stack sticky"><div class="card"><div class="card-head"><h3>Publishing</h3></div><div class="card-body">
      <div class="field"><label for="status">Status</label><select class="select" id="status" name="status"><option value="draft" @selected(old('status', $page->status) === 'draft')>Draft</option><option value="published" @selected(old('status', $page->status) === 'published')>Published</option></select></div>
    </div></div>
    @if ($page->exists)
      <button class="btn btn-danger btn-block" type="submit" form="delete-page">Delete page</button>
    @endif
    </div>
  </div>
</form>
@if ($page->exists)
  <form id="delete-page" method="POST" action="{{ route('admin.pages.destroy', $page) }}" data-confirm="“{{ $page->title }}” will be permanently deleted." data-confirm-title="Delete page?">@csrf @method('DELETE')</form>
@endif
@endsection
