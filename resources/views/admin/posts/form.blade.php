@extends('admin.layouts.app')
@section('title', $post->exists ? 'Edit post' : 'New post')

@section('content')
<div class="crumb"><a href="{{ route('admin.posts.index') }}">Blog</a> <x-admin.icon name="chevron-right" size="sm" /> {{ $post->exists ? $post->title : 'New post' }}</div>
<div class="page-head"><h1>{{ $post->exists ? $post->title : 'New post' }}</h1>
  <div class="actions">
    @if ($post->exists && $post->status === 'published' && ! $post->published_at?->isFuture())<a class="btn btn-secondary" href="{{ $post->url }}" target="_blank" rel="noopener"><x-admin.icon name="external" size="sm" /> View live</a>@endif
    <button class="btn btn-primary" type="submit" form="post-form"><x-admin.icon name="check" size="sm" /> Save post</button>
  </div></div>
<form id="post-form" method="POST" enctype="multipart/form-data" action="{{ $post->exists ? route('admin.posts.update', $post) : route('admin.posts.store') }}">
  @csrf @if ($post->exists) @method('PUT') @endif
  <div class="grid g-main">
    <div class="stack">
      <div class="card"><div class="card-body"><div class="form-grid">
        <div class="field full"><label for="title">Title <span class="req">*</span></label><input class="input @error('title') is-invalid @enderror" id="title" name="title" value="{{ old('title', $post->title) }}" required>@error('title')<div class="error">{{ $message }}</div>@enderror</div>
        <div class="field full"><label for="slug">URL slug</label><div class="input-group"><span class="addon">/blog/</span><input class="input @error('slug') is-invalid @enderror" id="slug" name="slug" value="{{ old('slug', $post->slug) }}" data-slug-from="#title"></div>@error('slug')<div class="error">{{ $message }}</div>@enderror</div>
        <div class="field full"><label for="excerpt">Excerpt</label><textarea class="textarea" id="excerpt" name="excerpt" rows="2" maxlength="500" data-count="300">{{ old('excerpt', $post->excerpt) }}</textarea></div>
        <div class="field full"><label for="content">Content</label><textarea class="textarea tall @error('content') is-invalid @enderror" id="content" name="content">{{ old('content', $post->content) }}</textarea><div class="help">Markdown supported.</div></div>
      </div></div></div>
      <div class="card"><div class="card-head"><h3>Cover image</h3></div><div class="card-body"><div class="form-grid">
        @include('admin.partials.image-field', ['name' => 'cover', 'label' => 'Cover', 'url' => $post->cover_url, 'removable' => true, 'wide' => true])
        <div class="field full"><label for="cover_alt">Cover alt text</label><input class="input" id="cover_alt" name="cover_alt" value="{{ old('cover_alt', $post->cover_alt) }}"></div>
      </div></div></div>
      <div class="card"><div class="card-head"><h3>SEO</h3></div><div class="card-body">@include('admin.partials.seo-fields', ['model' => $post, 'base' => 'blog/', 'schema' => true])</div></div>
    </div>
    <div class="stack sticky"><div class="card"><div class="card-head"><h3>Publishing</h3></div><div class="card-body">
      <div class="field"><label for="status">Status</label><select class="select" id="status" name="status"><option value="draft" @selected(old('status', $post->status) === 'draft')>Draft</option><option value="published" @selected(old('status', $post->status) === 'published')>Published</option></select></div>
      <div class="field mt-2"><label for="published_at">Publish date</label><input class="input" type="datetime-local" id="published_at" name="published_at" value="{{ old('published_at', $post->published_at?->format('Y-m-d\TH:i')) }}"><div class="help">Future dates schedule the post.</div></div>
    </div></div>
    @if ($post->exists)
      <button class="btn btn-danger btn-block" type="submit" form="delete-post">Delete post</button>
    @endif
    </div>
  </div>
</form>
@if ($post->exists)
  <form id="delete-post" method="POST" action="{{ route('admin.posts.destroy', $post) }}" data-confirm="“{{ $post->title }}” will be permanently deleted." data-confirm-title="Delete post?">@csrf @method('DELETE')</form>
@endif
@endsection
