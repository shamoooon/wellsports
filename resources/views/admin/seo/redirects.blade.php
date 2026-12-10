@extends('admin.layouts.app')
@section('title', 'Redirects')

@section('content')
<div class="crumb"><a href="{{ route('admin.seo.index') }}">SEO</a> <x-admin.icon name="chevron-right" size="sm" /> Redirects</div>
<div class="page-head"><div><h1>URL redirects</h1><p>Old URLs forward visitors and search engines to the new location. Slug changes on products, categories, sports, pages and posts add redirects automatically.</p></div></div>

<div class="grid g-main">
  <div class="card">
    <form class="toolbar" method="GET"><div class="search"><x-admin.icon name="search" size="sm" /><input class="input" type="search" name="q" value="{{ request('q') }}" placeholder="Search paths…"></div></form>
    @if ($redirects->isEmpty())
      @include('admin.partials.empty', ['icon' => 'link', 'title' => 'No redirects', 'text' => 'Add one with the form, or change a slug to create one automatically.'])
    @else
    <div class="table-wrap"><table class="table">
      <thead><tr><th>From</th><th></th><th>To</th><th>Type</th><th>Hits</th><th class="actions"><span class="sr-only">Actions</span></th></tr></thead>
      <tbody>@foreach ($redirects as $r)
        <tr>
          <td class="mono">{{ $r->from_path }}</td><td class="muted">→</td><td class="mono">{{ $r->to_path }}</td>
          <td><span class="badge plain tone-gray">{{ $r->status_code }}</span></td>
          <td class="muted">{{ $r->hits }}@if ($r->last_hit_at)<div class="t-sub">{{ $r->last_hit_at->diffForHumans() }}</div>@endif</td>
          <td class="actions"><form method="POST" action="{{ route('admin.redirects.destroy', $r) }}" data-confirm="Visitors to {{ $r->from_path }} will see a 404 page." data-confirm-title="Delete redirect?">@csrf @method('DELETE')<button class="btn btn-ghost btn-icon btn-sm" type="submit" title="Delete"><x-admin.icon name="trash" size="sm" /></button></form></td>
        </tr>
      @endforeach</tbody>
    </table></div>
    {{ $redirects->links() }}
    @endif
  </div>
  <form class="card sticky" method="POST" action="{{ route('admin.redirects.store') }}">
    @csrf
    <div class="card-head"><h3>Add redirect</h3></div>
    <div class="card-body">
      <div class="field"><label for="from_path">From path</label><input class="input @error('from_path') is-invalid @enderror" id="from_path" name="from_path" value="{{ old('from_path') }}" placeholder="/old-page" required>@error('from_path')<div class="error">{{ $message }}</div>@enderror</div>
      <div class="field mt-2"><label for="to_path">To path or URL</label><input class="input @error('to_path') is-invalid @enderror" id="to_path" name="to_path" value="{{ old('to_path') }}" placeholder="/products/new-page" required>@error('to_path')<div class="error">{{ $message }}</div>@enderror</div>
      <div class="field mt-2"><label for="status_code">Type</label><select class="select" id="status_code" name="status_code"><option value="301">301 — permanent</option><option value="302" @selected(old('status_code') == 302)>302 — temporary</option></select></div>
    </div>
    <div class="card-foot"><button class="btn btn-primary" type="submit">Add redirect</button></div>
  </form>
</div>
@endsection
