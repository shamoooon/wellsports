@extends('admin.layouts.app')
@section('title', 'Dashboard')

@section('content')
@php($u = auth()->user())
<div class="welcome">
  <div>
    <h1>{{ $greeting }}, {{ explode(' ', $u->name)[0] }}</h1>
    <p>
      @if ($stats['inquiries_unread'])
        You have <b style="color:#fff">{{ $stats['inquiries_unread'] }} unread {{ \Illuminate\Support\Str::plural('inquiry', $stats['inquiries_unread']) }}</b> waiting.
      @else
        All inquiries have been read. Here's how the website is doing.
      @endif
    </p>
  </div>
  <div class="actions">
    @can('products.manage')<a class="btn btn-secondary" href="{{ route('admin.products.create') }}"><x-admin.icon name="plus" size="sm" /> New product</a>@endcan
    @can('inquiries.manage')<a class="btn btn-primary" href="{{ route('admin.inquiries.index', ['status' => 'new']) }}"><x-admin.icon name="inbox" size="sm" /> Open inquiries</a>@endcan
  </div>
</div>

@if ($u->can('dashboard.view'))
<div class="grid g-4 mb-3">
  <a class="stat" href="{{ $u->can('products.manage') ? route('admin.products.index') : '#' }}">
    <div class="s-top"><span class="s-label">Products</span><span class="s-ico ico-brand"><x-admin.icon name="box" /></span></div>
    <div class="s-val">{{ number_format($stats['products']) }}</div>
    <div class="s-sub"><span class="badge tone-green">{{ $stats['products_published'] }} live</span><span class="badge tone-gray">{{ $stats['products_draft'] }} draft</span></div>
  </a>
  <a class="stat" href="{{ $u->can('categories.manage') ? route('admin.categories.index') : '#' }}">
    <div class="s-top"><span class="s-label">Categories</span><span class="s-ico ico-violet"><x-admin.icon name="folder" /></span></div>
    <div class="s-val">{{ number_format($stats['categories']) }}</div>
    <div class="s-sub">{{ $stats['categories_active'] }} visible on the website</div>
  </a>
  <a class="stat" href="{{ $u->can('inquiries.manage') ? route('admin.inquiries.index') : '#' }}">
    <div class="s-top"><span class="s-label">Inquiries</span><span class="s-ico ico-blue"><x-admin.icon name="inbox" /></span></div>
    <div class="s-val">{{ number_format($stats['inquiries']) }}</div>
    <div class="s-sub">
      @php($diff = $stats['this_month'] - $stats['last_month'])
      <span class="{{ $diff >= 0 ? 'trend-up' : 'trend-down' }}">{{ $diff >= 0 ? '▲' : '▼' }} {{ abs($diff) }}</span> {{ $stats['this_month'] }} this month vs {{ $stats['last_month'] }} last
    </div>
  </a>
  <a class="stat" href="{{ $u->can('customers.manage') ? route('admin.customers.index') : '#' }}">
    <div class="s-top"><span class="s-label">Customers</span><span class="s-ico ico-green"><x-admin.icon name="building" /></span></div>
    <div class="s-val">{{ number_format($stats['customers']) }}</div>
    <div class="s-sub">+{{ $stats['customers_month'] }} new this month</div>
  </a>
</div>

<div class="grid g-dash">
  <div class="stack">
    <div class="card">
      <div class="card-head">
        <div><h2>Inquiries — last 30 days</h2><p>{{ $chart->sum('total') }} received · {{ $stats['won'] }} won all-time</p></div>
        @can('inquiries.manage')<a class="btn btn-secondary btn-sm" href="{{ route('admin.inquiries.export') }}"><x-admin.icon name="download" size="sm" /> Export</a>@endcan
      </div>
      <div class="card-body">
        <div class="chart" role="img" aria-label="Bar chart of inquiries per day over the last 30 days">
          <div class="chart-grid"><span></span><span></span><span></span><span></span></div>
          @foreach ($chart as $day)
            <div class="bar {{ $day['total'] ? '' : 'zero' }}" style="height:{{ max(1.5, $day['total'] / $chartMax * 100) }}%">
              <span class="tip">{{ $day['label'] }} · {{ $day['total'] }} {{ \Illuminate\Support\Str::plural('inquiry', $day['total']) }}</span>
            </div>
          @endforeach
        </div>
        <div class="chart-axis"><span>{{ $chart->first()['label'] }}</span><span>{{ $chart[14]['label'] }}</span><span>Today</span></div>
      </div>
    </div>

    <div class="card">
      <div class="card-head"><h2>Recent inquiries</h2>@can('inquiries.manage')<a class="link" href="{{ route('admin.inquiries.index') }}">View all →</a>@endcan</div>
      @if ($recentInquiries->isEmpty())
        @include('admin.partials.empty', ['icon' => 'inbox', 'title' => 'No inquiries yet', 'text' => 'Inquiries submitted on the website appear here instantly.'])
      @else
        <div class="table-wrap"><table class="table">
          <thead><tr><th>Customer</th><th>Type</th><th>Status</th><th class="text-right">Received</th></tr></thead>
          <tbody>
          @foreach ($recentInquiries as $inq)
            <tr class="{{ $inq->read_at ? '' : 'unread' }}">
              <td>
                @can('inquiries.manage')<a class="t-title" href="{{ route('admin.inquiries.show', $inq) }}">{{ $inq->name }}</a>@else<span class="t-title">{{ $inq->name }}</span>@endcan
                <div class="t-sub">{{ $inq->club }}@if ($inq->product) · {{ $inq->product->name }}@endif</div>
              </td>
              <td><span class="badge plain tone-gray">{{ $inq->typeLabel() }}</span></td>
              <td><span class="badge tone-{{ $inq->statusTone() }}">{{ $inq->statusLabel() }}</span></td>
              <td class="text-right muted nowrap">{{ $inq->created_at->diffForHumans() }}</td>
            </tr>
          @endforeach
          </tbody>
        </table></div>
      @endif
    </div>
  </div>

  <div class="stack">
    <div class="card">
      <div class="card-head"><h2>Pipeline</h2></div>
      <div class="card-body">
        @php($totalInq = max(1, $statusCounts->sum()))
        <ul class="status-list">
          @foreach (config('admin.inquiry_statuses') as $key => $s)
            @php($n = (int) ($statusCounts[$key] ?? 0))
            <li>
              <a href="{{ $u->can('inquiries.manage') ? route('admin.inquiries.index', ['status' => $key]) : '#' }}"><span class="badge tone-{{ $s['tone'] }}">{{ $s['label'] }}</span></a>
              <div class="meter"><span class="tone-{{ $s['tone'] }}" style="width:{{ $n / $totalInq * 100 }}%;background:currentColor"></span></div>
              <b>{{ $n }}</b>
            </li>
          @endforeach
        </ul>
      </div>
    </div>

    <div class="card">
      <div class="card-head"><h2>Website health</h2></div>
      <div class="card-body tight">
        <a class="list-row" href="{{ $u->can('seo.manage') ? route('admin.seo.index', ['filter' => 'missing']) : '#' }}">
          <span class="s-ico ico-{{ $seoHealth['products_missing_meta'] ? 'amber' : 'green' }}" style="width:32px;height:32px;border-radius:9px;display:grid;place-items:center"><x-admin.icon name="globe" size="sm" /></span>
          <span class="grow">Products without a meta description</span><b>{{ $seoHealth['products_missing_meta'] }}</b>
        </a>
        <a class="list-row" href="{{ $u->can('media.manage') ? route('admin.media.index', ['filter' => 'missing_alt']) : '#' }}">
          <span class="s-ico ico-{{ $seoHealth['images_missing_alt'] ? 'amber' : 'green' }}" style="width:32px;height:32px;border-radius:9px;display:grid;place-items:center"><x-admin.icon name="image" size="sm" /></span>
          <span class="grow">Images missing alt text</span><b>{{ $seoHealth['images_missing_alt'] }}</b>
        </a>
        <a class="list-row" href="{{ $u->can('products.manage') ? route('admin.products.index') : '#' }}">
          <span class="s-ico ico-{{ $seoHealth['products_without_images'] ? 'amber' : 'green' }}" style="width:32px;height:32px;border-radius:9px;display:grid;place-items:center"><x-admin.icon name="box" size="sm" /></span>
          <span class="grow">Products without images</span><b>{{ $seoHealth['products_without_images'] }}</b>
        </a>
        <div class="list-row muted" style="font-size:13px">{{ $stats['pages'] }} pages · {{ $stats['posts'] }} blog posts · {{ $stats['faqs'] }} FAQs live</div>
      </div>
    </div>

    @if ($topProducts->isNotEmpty())
    <div class="card">
      <div class="card-head"><h2>Most-requested products</h2></div>
      <div class="card-body tight">
        @foreach ($topProducts as $p)
          <a class="list-row" href="{{ $u->can('products.manage') ? route('admin.products.edit', $p) : '#' }}"><span class="grow truncate">{{ $p->name }}</span><span class="badge plain tone-brand">{{ $p->enquiries_count }}</span></a>
        @endforeach
      </div>
    </div>
    @endif

    <div class="card">
      <div class="card-head"><h2>Recent activity</h2>@can('activity.view')<a class="link" href="{{ route('admin.activity.index') }}">All →</a>@endcan</div>
      @if ($recentActivity->isEmpty())
        @include('admin.partials.empty', ['icon' => 'activity', 'title' => 'No activity yet'])
      @else
        <ul class="feed">
          @foreach ($recentActivity as $log)
            <li>
              <span class="f-ico tone-{{ $log->tone() }}"><x-admin.icon name="activity" size="sm" /></span>
              <div class="f-text"><b>{{ $log->user?->name ?? 'Website' }}</b> {{ \Illuminate\Support\Str::lcfirst($log->description) }}<time datetime="{{ $log->created_at->toIso8601String() }}">{{ $log->created_at->diffForHumans() }}</time></div>
            </li>
          @endforeach
        </ul>
      @endif
    </div>
  </div>
</div>
@else
  <div class="card"><div class="card-body">Use the menu to open the areas you have access to.</div></div>
@endif
@endsection
