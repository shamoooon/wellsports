@extends('admin.layouts.app')
@section('title', $customer->name)

@section('content')
<div class="crumb"><a href="{{ route('admin.customers.index') }}">Customers</a> <x-admin.icon name="chevron-right" size="sm" /> {{ $customer->name }}</div>
<div class="page-head">
  <div class="flex"><span class="avatar lg">{{ collect(explode(' ', $customer->name))->take(2)->map(fn ($p) => mb_strtoupper(mb_substr($p, 0, 1)))->implode('') }}</span>
    <div><h1>{{ $customer->name }}</h1><p>{{ $customer->company ?: 'No company' }} · customer since {{ $customer->created_at->format('M Y') }}</p></div></div>
  <div class="actions">
    <a class="btn btn-secondary" href="mailto:{{ $customer->email }}"><x-admin.icon name="mail" size="sm" /> Email</a>
    <a class="btn btn-primary" href="{{ route('admin.customers.edit', $customer) }}"><x-admin.icon name="edit" size="sm" /> Edit</a>
  </div>
</div>
<div class="grid g-main">
  <div class="stack">
    <div class="grid g-3">
      <div class="stat"><div class="s-label">Total inquiries</div><div class="s-val mt-1">{{ $customer->enquiries->count() }}</div></div>
      <div class="stat"><div class="s-label">Won</div><div class="s-val mt-1">{{ $statusCounts['won'] ?? 0 }}</div></div>
      <div class="stat"><div class="s-label">Open</div><div class="s-val mt-1">{{ ($statusCounts['new'] ?? 0) + ($statusCounts['in_progress'] ?? 0) + ($statusCounts['quoted'] ?? 0) }}</div></div>
    </div>
    <div class="card">
      <div class="card-head"><h3>Inquiry history</h3></div>
      @if ($customer->enquiries->isEmpty())
        @include('admin.partials.empty', ['icon' => 'inbox', 'title' => 'No inquiries'])
      @else
      <div class="table-wrap"><table class="table">
        <thead><tr><th>Ref</th><th>Request</th><th>Qty</th><th>Status</th><th class="text-right">Date</th></tr></thead>
        <tbody>@foreach ($customer->enquiries as $inq)
          <tr>
            <td><a class="mono link" href="{{ route('admin.inquiries.show', $inq) }}">{{ $inq->reference() }}</a></td>
            <td>{{ $inq->typeLabel() }}<div class="t-sub">{{ $inq->product?->name ?? $inq->sport }}</div></td>
            <td>{{ $inq->quantity }}</td>
            <td><span class="badge tone-{{ $inq->statusTone() }}">{{ $inq->statusLabel() }}</span></td>
            <td class="text-right muted nowrap">{{ $inq->created_at->format('j M Y') }}</td>
          </tr>
        @endforeach</tbody>
      </table></div>
      @endif
    </div>
  </div>
  <div class="stack sticky">
    <div class="card"><div class="card-head"><h3>Contact details</h3></div><div class="card-body">
      <dl class="dl" style="grid-template-columns:80px 1fr">
        <dt>Email</dt><dd><a class="link" href="mailto:{{ $customer->email }}">{{ $customer->email }}</a></dd>
        <dt>Phone</dt><dd>{{ $customer->phone ?: '—' }}</dd>
        <dt>Company</dt><dd>{{ $customer->company ?: '—' }}</dd>
        <dt>Country</dt><dd>{{ $customer->country ?: '—' }}</dd>
        <dt>Website</dt><dd>@if ($customer->website)<a class="link" href="{{ $customer->website }}" target="_blank" rel="noopener noreferrer">{{ preg_replace('#^https?://#', '', $customer->website) }}</a>@else — @endif</dd>
        <dt>Address</dt><dd style="white-space:pre-line">{{ $customer->address ?: '—' }}</dd>
      </dl>
    </div></div>
    <div class="card"><div class="card-head"><h3>Notes</h3></div><div class="card-body"><div style="white-space:pre-line" class="{{ $customer->notes ? '' : 'muted' }}">{{ $customer->notes ?: 'No notes yet.' }}</div></div></div>
    <form method="POST" action="{{ route('admin.customers.destroy', $customer) }}" data-confirm="Delete {{ $customer->name }}? Their inquiries are kept but unlinked." data-confirm-title="Delete customer?">@csrf @method('DELETE')<button class="btn btn-danger btn-block" type="submit"><x-admin.icon name="trash" size="sm" /> Delete customer</button></form>
  </div>
</div>
@endsection
