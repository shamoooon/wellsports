@extends('admin.layouts.app')
@section('title', 'Activity log')

@section('content')
<div class="page-head"><div><h1>Activity log</h1><p>Every change made in the admin panel, plus sign-ins and new website inquiries.</p></div></div>
<div class="card">
  <form class="toolbar" method="GET">
    <div class="search"><x-admin.icon name="search" size="sm" /><input class="input" type="search" name="q" value="{{ request('q') }}" placeholder="Search descriptions…"></div>
    <select class="select" name="user" data-autosubmit aria-label="User"><option value="">All users</option>@foreach ($users as $u)<option value="{{ $u->id }}" @selected(request('user') == $u->id)>{{ $u->name }}</option>@endforeach</select>
    <select class="select" name="module" data-autosubmit aria-label="Module"><option value="">All modules</option>@foreach ($modules as $m)<option value="{{ $m }}" @selected(request('module') === $m)>{{ ucfirst($m) }}</option>@endforeach</select>
    <input class="input" type="date" name="from" value="{{ request('from') }}" aria-label="From" style="width:150px">
    <input class="input" type="date" name="to" value="{{ request('to') }}" aria-label="To" style="width:150px">
    <button class="btn btn-secondary btn-sm" type="submit">Apply</button>
    @if (request()->query())<a class="btn btn-ghost btn-sm" href="{{ route('admin.activity.index') }}">Reset</a>@endif
  </form>
  @if ($logs->isEmpty())
    @include('admin.partials.empty', ['icon' => 'activity', 'title' => 'No activity found'])
  @else
  <div class="table-wrap"><table class="table">
    <thead><tr><th>When</th><th>User</th><th>Action</th><th>Description</th><th>IP address</th></tr></thead>
    <tbody>@foreach ($logs as $log)
      <tr>
        <td class="nowrap muted" title="{{ $log->created_at->format('j M Y H:i:s') }}">{{ $log->created_at->format('j M, H:i') }}</td>
        <td class="nowrap">{{ $log->user?->name ?? 'Website visitor' }}</td>
        <td><span class="badge plain tone-{{ $log->tone() }} mono">{{ $log->action }}</span></td>
        <td>{{ $log->description }}</td>
        <td class="mono muted">{{ $log->ip_address }}</td>
      </tr>
    @endforeach</tbody>
  </table></div>
  {{ $logs->links() }}
  @endif
</div>
@endsection
