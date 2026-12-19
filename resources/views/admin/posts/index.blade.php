@extends('admin.layouts.app')
@section('title', 'Blog')

@section('content')
<div class="page-head">
  <div><h1>Blog</h1><p>Published posts appear at <a class="link" href="{{ route('blog.index') }}" target="_blank" rel="noopener">/blog</a> and in the “Our Story” menu.</p></div>
  <div class="actions"><a class="btn btn-primary" href="{{ route('admin.posts.create') }}"><x-admin.icon name="plus" size="sm" /> New post</a></div>
</div>
<div class="card">
  <form class="toolbar" method="GET">
    <div class="search"><x-admin.icon name="search" size="sm" /><input class="input" type="search" name="q" value="{{ request('q') }}" placeholder="Search posts…"></div>
    <select class="select" name="status" data-autosubmit aria-label="Status"><option value="">All statuses</option><option value="published" @selected(request('status') === 'published')>Published</option><option value="draft" @selected(request('status') === 'draft')>Draft</option></select>
  </form>
  @if ($posts->isEmpty())
    @include('admin.partials.empty', ['icon' => 'pen', 'title' => 'No posts yet', 'text' => 'Share kit launches, guides and club stories.', 'action' => '<a class="btn btn-primary" href="'.route('admin.posts.create').'">Write a post</a>'])
  @else
  <div class="table-wrap"><table class="table">
    <thead><tr><th>Post</th><th>Author</th><th>Status</th><th>Published</th><th class="actions"><span class="sr-only">Actions</span></th></tr></thead>
    <tbody>@foreach ($posts as $post)
      <tr>
        <td><div class="flex">@if ($post->cover_url)<img class="thumb" src="{{ $post->cover_url }}" alt="">@else<span class="thumb-ph"><x-admin.icon name="pen" size="sm" /></span>@endif<div><a class="t-title" href="{{ route('admin.posts.edit', $post) }}">{{ $post->title }}</a><div class="t-sub">/blog/{{ $post->slug }}</div></div></div></td>
        <td>{{ $post->author?->name ?? '—' }}</td>
        <td>@if ($post->status === 'published' && $post->published_at?->isFuture())<span class="badge tone-blue">Scheduled</span>@elseif ($post->status === 'published')<span class="badge tone-green">Published</span>@else<span class="badge tone-gray">Draft</span>@endif</td>
        <td class="muted nowrap">{{ $post->published_at?->format('j M Y') ?? '—' }}</td>
        <td class="actions">
          @if ($post->status === 'published' && ! $post->published_at?->isFuture())<a class="btn btn-ghost btn-icon btn-sm" href="{{ $post->url }}" target="_blank" rel="noopener" title="View"><x-admin.icon name="eye" size="sm" /></a>@endif
          <a class="btn btn-secondary btn-sm" href="{{ route('admin.posts.edit', $post) }}">Edit</a>
          <form method="POST" action="{{ route('admin.posts.destroy', $post) }}" data-confirm="“{{ $post->title }}” will be permanently deleted." data-confirm-title="Delete post?">@csrf @method('DELETE')<button class="btn btn-ghost btn-icon btn-sm" type="submit" title="Delete"><x-admin.icon name="trash" size="sm" /></button></form>
        </td>
      </tr>
    @endforeach</tbody>
  </table></div>
  {{ $posts->links() }}
  @endif
</div>
@endsection
