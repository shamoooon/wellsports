@extends('admin.layouts.app')
@section('title', 'Inquiries & RFQs')

@section('content')
<div class="page-head">
  <div><h1>Inquiries &amp; RFQs</h1><p>Sample requests from the homepage form and quotation requests from product pages arrive here automatically.</p></div>
  <div class="actions"><a class="btn btn-secondary" href="{{ route('admin.inquiries.export', request()->query()) }}"><x-admin.icon name="download" size="sm" /> Export CSV</a></div>
</div>

<div class="card" data-bulk>
  <div class="toolbar" style="padding-bottom:0;border:0">
    <div class="seg">
      <a class="{{ !request('status') ? 'on' : '' }}" href="{{ request()->fullUrlWithQuery(['status' => null, 'page' => null]) }}">All <span class="n">{{ $total }}</span></a>
      @foreach (config('admin.inquiry_statuses') as $key => $s)
        <a class="{{ request('status') === $key ? 'on' : '' }}" href="{{ request()->fullUrlWithQuery(['status' => $key, 'page' => null]) }}">{{ $s['label'] }} <span class="n">{{ $statusCounts[$key] ?? 0 }}</span></a>
      @endforeach
    </div>
  </div>
  <form class="toolbar" method="GET">
    @if (request('status'))<input type="hidden" name="status" value="{{ request('status') }}">@endif
    <div class="search"><x-admin.icon name="search" size="sm" /><input class="input" type="search" name="q" value="{{ request('q') }}" placeholder="Name, email, club, message…"></div>
    <select class="select" name="type" data-autosubmit aria-label="Type">
      <option value="">All types</option>
      @foreach (config('admin.inquiry_types') as $k => $label)<option value="{{ $k }}" @selected(request('type') === $k)>{{ $label }}</option>@endforeach
    </select>
    <select class="select" name="assigned" data-autosubmit aria-label="Assigned to">
      <option value="">Anyone</option>
      <option value="none" @selected(request('assigned') === 'none')>Unassigned</option>
      @foreach ($staff as $s)<option value="{{ $s->id }}" @selected(request('assigned') == $s->id)>{{ $s->name }}</option>@endforeach
    </select>
    <input class="input" type="date" name="from" value="{{ request('from') }}" aria-label="From date" style="width:150px">
    <input class="input" type="date" name="to" value="{{ request('to') }}" aria-label="To date" style="width:150px">
    <label class="check"><input type="checkbox" name="unread" value="1" data-autosubmit @checked(request('unread') === '1')> Unread</label>
    <button class="btn btn-secondary btn-sm" type="submit">Apply</button>
    @if (request()->hasAny(['q','type','assigned','from','to','unread','status']))<a class="btn btn-ghost btn-sm" href="{{ route('admin.inquiries.index') }}">Reset</a>@endif
  </form>

  <form id="bulk-form" method="POST" action="{{ route('admin.inquiries.bulk') }}" data-confirm="Apply this action to the selected inquiries?" data-confirm-label="Apply" data-confirm-tone="neutral">
    @csrf
    <div class="bulkbar">
      <b><span data-bulk-count>0</span> selected</b>
      <select class="select" name="action" style="width:auto;height:32px" aria-label="Bulk action">
        <optgroup label="Set status">@foreach (config('admin.inquiry_statuses') as $k => $s)<option value="{{ $k }}">{{ $s['label'] }}</option>@endforeach</optgroup>
        <option value="read">Mark as read</option>
        <option value="unread">Mark as unread</option>
        <option value="delete">Delete</option>
      </select>
      <button class="btn btn-primary btn-sm" type="submit">Apply</button>
      <button class="btn btn-ghost btn-sm" type="button" data-bulk-clear>Clear</button>
    </div>
  </form>

  @if ($inquiries->isEmpty())
    @include('admin.partials.empty', ['icon' => 'inbox', 'title' => request()->query() ? 'No inquiries match your filters' : 'No inquiries yet', 'text' => 'When customers submit the website forms, their inquiries appear here instantly.'])
  @else
  <div class="table-wrap"><table class="table">
    <thead><tr>
      <th class="chk"><input class="cb" type="checkbox" data-bulk-all aria-label="Select all"></th>
      <th>Ref</th><th>Customer</th><th>Request</th><th>Status</th><th>Assigned</th><th class="text-right">Received</th>
    </tr></thead>
    <tbody>
      @foreach ($inquiries as $inq)
        <tr class="{{ $inq->read_at ? '' : 'unread' }}">
          <td class="chk"><input class="cb" type="checkbox" name="ids[]" value="{{ $inq->id }}" form="bulk-form" data-bulk-item aria-label="Select {{ $inq->reference() }}"></td>
          <td class="nowrap">@unless ($inq->read_at)<span class="dot-unread" title="Unread"></span> @endunless<a class="mono link" href="{{ route('admin.inquiries.show', $inq) }}">{{ $inq->reference() }}</a></td>
          <td>
            <a class="t-title" href="{{ route('admin.inquiries.show', $inq) }}">{{ $inq->name }}</a>
            <div class="t-sub">{{ $inq->club }} · {{ $inq->email }}</div>
          </td>
          <td style="max-width:320px">
            <span class="badge plain {{ $inq->type === 'quote' ? 'tone-violet' : 'tone-gray' }}">{{ $inq->typeLabel() }}</span>
            <div class="t-sub truncate">{{ $inq->product?->name ?? $inq->sport }} · Qty {{ $inq->quantity }}@if ($inq->artwork_path || ! empty($inq->kit_config['files'])) · <x-admin.icon name="paperclip" size="sm" style="display:inline;vertical-align:-3px" />@endif</div>
          </td>
          <td><span class="badge tone-{{ $inq->statusTone() }}">{{ $inq->statusLabel() }}</span></td>
          <td>{{ $inq->assignee?->name ?? '—' }}</td>
          <td class="text-right muted nowrap" title="{{ $inq->created_at->format('j M Y H:i') }}">{{ $inq->created_at->diffForHumans() }}</td>
        </tr>
      @endforeach
    </tbody>
  </table></div>
  {{ $inquiries->links() }}
  @endif
</div>
@endsection
