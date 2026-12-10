@extends('admin.layouts.app')
@section('title', 'Customers')

@section('content')
@php
  $sortLink = function ($col, $label) {
      $dir = request('sort') === $col && request('dir') === 'asc' ? 'desc' : 'asc';
      return '<a href="'.e(request()->fullUrlWithQuery(['sort' => $col, 'dir' => $dir])).'">'.e($label).(request('sort') === $col ? (request('dir') === 'asc' ? ' ↑' : ' ↓') : '').'</a>';
  };
@endphp
<div class="page-head">
  <div><h1>Customers</h1><p>Created automatically from website inquiries, matched by email address.</p></div>
  <div class="actions"><a class="btn btn-secondary" href="{{ route('admin.customers.export', request()->query()) }}"><x-admin.icon name="download" size="sm" /> Export CSV</a></div>
</div>
<div class="card">
  <form class="toolbar" method="GET">
    <div class="search"><x-admin.icon name="search" size="sm" /><input class="input" type="search" name="q" value="{{ request('q') }}" placeholder="Name, email, company, phone…"></div>
    <button class="btn btn-secondary btn-sm" type="submit">Search</button>
    @if (request('q'))<a class="btn btn-ghost btn-sm" href="{{ route('admin.customers.index') }}">Reset</a>@endif
  </form>
  @if ($customers->isEmpty())
    @include('admin.partials.empty', ['icon' => 'building', 'title' => request('q') ? 'No customers match' : 'No customers yet', 'text' => 'Customers are added automatically when someone submits an inquiry.'])
  @else
  <div class="table-wrap"><table class="table">
    <thead><tr><th>{!! $sortLink('name', 'Customer') !!}</th><th>{!! $sortLink('company', 'Company') !!}</th><th>Phone</th><th>{!! $sortLink('enquiries_count', 'Inquiries') !!}</th><th>{!! $sortLink('last_inquiry_at', 'Last inquiry') !!}</th><th class="actions"><span class="sr-only">Actions</span></th></tr></thead>
    <tbody>
      @foreach ($customers as $c)
        <tr>
          <td><div class="flex"><span class="avatar gray">{{ collect(explode(' ', $c->name))->take(2)->map(fn ($p) => mb_strtoupper(mb_substr($p, 0, 1)))->implode('') }}</span><div><a class="t-title" href="{{ route('admin.customers.show', $c) }}">{{ $c->name }}</a><div class="t-sub">{{ $c->email }}</div></div></div></td>
          <td>{{ $c->company ?? '—' }}</td>
          <td>{{ $c->phone ?? '—' }}</td>
          <td><span class="badge plain tone-brand">{{ $c->enquiries_count }}</span></td>
          <td class="muted nowrap">{{ $c->last_inquiry_at?->diffForHumans() ?? '—' }}</td>
          <td class="actions"><a class="btn btn-secondary btn-sm" href="{{ route('admin.customers.show', $c) }}">View</a></td>
        </tr>
      @endforeach
    </tbody>
  </table></div>
  {{ $customers->links() }}
  @endif
</div>
@endsection
