@extends('admin.layouts.app')
@section('title', 'Search')

@section('content')
<div class="page-head"><div><h1>Search results</h1><p>{{ mb_strlen($q) < 2 ? 'Type at least two characters.' : 'Results for “'.$q.'”' }}</p></div></div>
@php($total = collect($results)->sum(fn ($r) => $r->count()))
@if (mb_strlen($q) >= 2 && $total === 0)
  <div class="card">@include('admin.partials.empty', ['icon' => 'search', 'title' => 'Nothing found', 'text' => 'Try a product name, SKU, customer email or club name.'])</div>
@endif
<div class="grid g-3">
  @if ($results['products']->isNotEmpty())
    <div class="card"><div class="card-head"><h3>Products</h3><span class="muted">{{ $results['products']->count() }}</span></div>
      @foreach ($results['products'] as $p)<a class="list-row" href="{{ route('admin.products.edit', $p) }}"><x-admin.icon name="box" size="sm" /><span class="grow truncate">{{ $p->name }}<span class="t-sub" style="display:block">{{ $p->category?->name }}</span></span></a>@endforeach</div>
  @endif
  @if ($results['inquiries']->isNotEmpty())
    <div class="card"><div class="card-head"><h3>Inquiries</h3><span class="muted">{{ $results['inquiries']->count() }}</span></div>
      @foreach ($results['inquiries'] as $i)<a class="list-row" href="{{ route('admin.inquiries.show', $i) }}"><x-admin.icon name="inbox" size="sm" /><span class="grow truncate">{{ $i->name }} · {{ $i->club }}<span class="t-sub" style="display:block">{{ $i->reference() }} · {{ $i->created_at->format('j M Y') }}</span></span><span class="badge tone-{{ $i->statusTone() }}">{{ $i->statusLabel() }}</span></a>@endforeach</div>
  @endif
  @if ($results['customers']->isNotEmpty())
    <div class="card"><div class="card-head"><h3>Customers</h3><span class="muted">{{ $results['customers']->count() }}</span></div>
      @foreach ($results['customers'] as $c)<a class="list-row" href="{{ route('admin.customers.show', $c) }}"><x-admin.icon name="building" size="sm" /><span class="grow truncate">{{ $c->name }}<span class="t-sub" style="display:block">{{ $c->email }}</span></span></a>@endforeach</div>
  @endif
</div>
@endsection
