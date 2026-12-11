@extends('admin.layouts.app')
@section('title', 'Kit requests')

@section('content')
@php
  $cur = config('wellsports.kit_builder.currency', '£');
  $types = collect(config('admin.inquiry_types'))->only(\App\Models\Enquiry::KIT_TYPES);
  $short = ['kit_builder' => 'Design yourself', 'design_request' => 'Design request', 'club_vote' => 'Club vote'];
  $tones = ['kit_builder' => 'tone-blue', 'design_request' => 'tone-violet', 'club_vote' => 'tone-amber'];
@endphp
<div class="page-head">
  <div><h1>Kit requests</h1><p>Everything submitted from the <a class="link" href="{{ route('kit-builder') }}" target="_blank" rel="noopener">kit builder</a>. Open a request to see the full kit, logos, colours and quantities, reply to the club and track its status.</p></div>
  <div class="actions"><a class="btn btn-secondary" href="{{ route('admin.inquiries.export', array_filter(['type' => request('type'), 'status' => request('status')])) }}"><x-admin.icon name="download" size="sm" /> Export CSV</a></div>
</div>

<div class="grid g-4 mb-3">
  <div class="card stat"><div class="card-body"><small class="muted">All requests</small><div style="font-size:26px;font-weight:700">{{ number_format($stats['total']) }}</div></div></div>
  <div class="card stat"><div class="card-body"><small class="muted">New</small><div style="font-size:26px;font-weight:700">{{ number_format($stats['new']) }}</div></div></div>
  <div class="card stat"><div class="card-body"><small class="muted">This month</small><div style="font-size:26px;font-weight:700">{{ number_format($stats['month']) }}</div></div></div>
  <div class="card stat"><div class="card-body"><small class="muted">Open estimated value</small><div style="font-size:26px;font-weight:700">{{ $cur }}{{ number_format($stats['value'], 2) }}</div></div></div>
</div>

<div class="card">
  <div class="card-body" style="padding-bottom:0">
    <div class="seg">
      <a class="{{ request('type') ? '' : 'on' }}" href="{{ route('admin.kit-requests.index', request()->except(['type', 'page'])) }}">All <span class="n">{{ $stats['total'] }}</span></a>
      @foreach ($short as $k => $label)
        <a class="{{ request('type') === $k ? 'on' : '' }}" href="{{ route('admin.kit-requests.index', ['type' => $k] + request()->except(['type', 'page'])) }}">{{ $label }} <span class="n">{{ $typeCounts[$k] ?? 0 }}</span></a>
      @endforeach
    </div>
  </div>
  <form class="toolbar" method="GET">
    @if (request('type'))<input type="hidden" name="type" value="{{ request('type') }}">@endif
    <div class="search"><x-admin.icon name="search" size="sm" /><input class="input" type="search" name="q" value="{{ request('q') }}" placeholder="Club, name, email, kit…"></div>
    <select class="select" name="sport" data-autosubmit aria-label="Sport">
      <option value="">All sports</option>
      @foreach ($sports as $s)<option value="{{ $s }}" @selected(request('sport') === $s)>{{ $s }}</option>@endforeach
    </select>
    <select class="select" name="status" data-autosubmit aria-label="Status">
      <option value="">All statuses</option>
      @foreach (config('admin.inquiry_statuses') as $k => $s)<option value="{{ $k }}" @selected(request('status') === $k)>{{ $s['label'] }}</option>@endforeach
    </select>
    @if (request()->hasAny(['q', 'sport', 'status', 'type']))<a class="btn btn-ghost btn-sm" href="{{ route('admin.kit-requests.index') }}">Reset</a>@endif
  </form>
  @if ($requests->isEmpty())
    @include('admin.partials.empty', ['icon' => 'inbox', 'title' => 'No kit requests yet', 'action' => ''])
  @else
  <div class="table-wrap"><table class="table">
    <thead><tr><th>Request</th><th>Club</th><th>Type</th><th>Sport</th><th>Kit</th><th>Quantity</th><th class="text-right">Est. total</th><th>Status</th><th>Received</th></tr></thead>
    <tbody>
      @foreach ($requests as $r)
        @php($kits = collect($r->kit_config['kits'] ?? []))
        <tr>
          <td>@unless ($r->read_at)<span class="dot-unread" title="Unread"></span>@endunless <a class="t-title mono" href="{{ route('admin.inquiries.show', $r) }}">{{ $r->reference() }}</a></td>
          <td><b>{{ $r->club }}</b><div class="muted">{{ $r->name }}</div></td>
          <td><span class="badge {{ $tones[$r->type] ?? 'tone-gray' }}">{{ $short[$r->type] ?? $r->typeLabel() }}</span></td>
          <td>{{ $r->sport }}</td>
          <td style="max-width:260px">
            @if ($kits->isNotEmpty())
              <span class="truncate" style="display:block" title="{{ $kits->pluck('name')->implode(', ') }}">{{ $kits->pluck('name')->implode(', ') }}</span>
            @elseif (! empty($r->kit_config['vote']))
              <span class="muted">{{ $r->kit_config['vote']['design_count'] }} designs · closes {{ \Illuminate\Support\Carbon::parse($r->kit_config['vote']['deadline'])->format('j M') }}</span>
            @else<span class="muted">—</span>@endif
          </td>
          <td>{{ $r->quantity }}</td>
          <td class="text-right">{{ $r->estimated_total !== null ? $cur.number_format((float) $r->estimated_total, 2) : '—' }}</td>
          <td><span class="badge tone-{{ $r->statusTone() }}">{{ $r->statusLabel() }}</span></td>
          <td class="muted" title="{{ $r->created_at->format('j M Y H:i') }}">{{ $r->created_at->diffForHumans() }}</td>
        </tr>
      @endforeach
    </tbody>
  </table></div>
  {{ $requests->links() }}
  @endif
</div>
@endsection
