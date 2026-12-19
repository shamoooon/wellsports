@extends('admin.layouts.app')
@section('title', 'Pages')

@section('content')
<div class="page-head">
  <div><h1>Pages</h1><p>Standalone content pages such as Privacy, Terms and the Size guide.</p></div>
  <div class="actions"><a class="btn btn-primary" href="{{ route('admin.pages.create') }}"><x-admin.icon name="plus" size="sm" /> New page</a></div>
</div>

@php($existing = \App\Models\Page::whereIn('slug', array_keys($linked))->get()->keyBy('slug'))
<div class="grid g-3 mb-3">
  @foreach ($linked as $slug => $where)
    @php($p = $existing[$slug] ?? null)
    <div class="tile-link" style="align-items:center">
      <span class="s-ico {{ $p?->status === 'published' ? 'ico-green' : 'ico-amber' }}"><x-admin.icon :name="$p?->status === 'published' ? 'check' : 'alert'" /></span>
      <div class="grow"><h3>/pages/{{ $slug }}</h3><p>{{ $where }} — {{ $p ? ($p->status === 'published' ? 'live' : 'draft, link inactive') : 'not created yet' }}</p></div>
      @if ($p)<a class="btn btn-secondary btn-sm" href="{{ route('admin.pages.edit', $p) }}">Edit</a>@else<a class="btn btn-primary btn-sm" href="{{ route('admin.pages.create', ['slug' => $slug]) }}">Create</a>@endif
    </div>
  @endforeach
</div>

<div class="card">
  <form class="toolbar" method="GET">
    <div class="search"><x-admin.icon name="search" size="sm" /><input class="input" type="search" name="q" value="{{ request('q') }}" placeholder="Search pages…"></div>
    <select class="select" name="status" data-autosubmit aria-label="Status"><option value="">All statuses</option><option value="published" @selected(request('status') === 'published')>Published</option><option value="draft" @selected(request('status') === 'draft')>Draft</option></select>
  </form>
  @if ($pages->isEmpty())
    @include('admin.partials.empty', ['icon' => 'file', 'title' => 'No pages yet', 'action' => '<a class="btn btn-primary" href="'.route('admin.pages.create').'">New page</a>'])
  @else
  <div class="table-wrap"><table class="table">
    <thead><tr><th>Title</th><th>URL</th><th>Status</th><th>Updated</th><th class="actions"><span class="sr-only">Actions</span></th></tr></thead>
    <tbody>@foreach ($pages as $page)
      <tr>
        <td><a class="t-title" href="{{ route('admin.pages.edit', $page) }}">{{ $page->title }}</a></td>
        <td class="mono muted">/pages/{{ $page->slug }}</td>
        <td>{!! $page->status === 'published' ? '<span class="badge tone-green">Published</span>' : '<span class="badge tone-gray">Draft</span>' !!}</td>
        <td class="muted">{{ $page->updated_at->diffForHumans() }}</td>
        <td class="actions">
          @if ($page->status === 'published')<a class="btn btn-ghost btn-icon btn-sm" href="{{ $page->url }}" target="_blank" rel="noopener" title="View"><x-admin.icon name="eye" size="sm" /></a>@endif
          <a class="btn btn-secondary btn-sm" href="{{ route('admin.pages.edit', $page) }}">Edit</a>
          <form method="POST" action="{{ route('admin.pages.destroy', $page) }}" data-confirm="“{{ $page->title }}” will be permanently deleted." data-confirm-title="Delete page?">@csrf @method('DELETE')<button class="btn btn-ghost btn-icon btn-sm" type="submit" title="Delete"><x-admin.icon name="trash" size="sm" /></button></form>
        </td>
      </tr>
    @endforeach</tbody>
  </table></div>
  {{ $pages->links() }}
  @endif
</div>
@endsection
