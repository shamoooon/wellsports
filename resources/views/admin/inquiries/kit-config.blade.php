{{-- Full kit builder configuration for an enquiry. Expects $inquiry --}}
@php
  $k = $inquiry->kit_config;
  $cur = $k['currency'] ?? config('wellsports.kit_builder.currency', '£');
  $fmt = fn ($n) => $n === null ? '—' : $cur.number_format((float) $n, 2);
  $kits = $k['kits'] ?? [];
  $design = $k['design'] ?? [];
  $files = $inquiry->kitFiles();
  $swatch = function ($c) {
    if (! $c) { return '<span class="muted">—</span>'; }
    return '<span style="display:inline-flex;align-items:center;gap:8px"><span style="width:18px;height:18px;border-radius:50%;border:1px solid rgba(0,0,0,.2);background:'.e($c['hex']).'"></span>'.e($c['name'] ?: '').' <span class="mono muted">'.e(strtoupper($c['hex'])).'</span></span>';
  };
  $priced = collect($kits)->contains(fn ($l) => isset($l['line_total']) && $l['line_total'] !== null);
@endphp
<div class="card">
  <div class="card-head">
    <div><h3>Kit configuration</h3><p>{{ $k['mode_label'] ?? $inquiry->typeLabel() }} · {{ $k['sport']['name'] ?? $inquiry->sport }}</p></div>
    @if (! empty($k['sport']['id']) && auth()->user()->can('categories.manage'))<a class="link" href="{{ route('admin.sports.edit', $k['sport']['id']) }}">Sport →</a>@endif
  </div>
  <div class="card-body">
    @if ($kits)
      <div class="section-title">Kit</div>
      <div class="table-wrap mb-3"><table class="table">
        <thead><tr><th>Item</th>@if (isset($kits[0]['kids_qty']))<th class="text-right">Kids</th><th class="text-right">Adult</th>@if ($priced)<th class="text-right">Line total</th>@endif @endif</tr></thead>
        <tbody>
          @foreach ($kits as $line)
            <tr>
              <td><div class="flex">
                @if (! empty($line['image']))<img class="thumb" src="{{ media_url($line['image']) }}" alt="" style="object-fit:contain;background:#eceef8">@endif
                <div>
                  @php($exists = ! empty($line['id']) && \App\Models\KitOption::whereKey($line['id'])->exists())
                  @if ($exists && auth()->user()->can('kit_builder.manage'))<a class="t-title" href="{{ route('admin.kit-builder.options.edit', $line['id']) }}">{{ $line['name'] }}</a>@else<b>{{ $line['name'] }}</b>@endif
                  <div class="muted">{{ $line['group'] ?? '' }}@if (($line['style'] ?? '') === 'eco') · Eco @endif</div>
                </div>
              </div></td>
              @if (isset($line['kids_qty']))
                <td class="text-right">{{ $line['kids_qty'] }}@if ($line['kids_price'] !== null)<div class="muted">× {{ $fmt($line['kids_price']) }}</div>@endif</td>
                <td class="text-right">{{ $line['adult_qty'] }}@if ($line['adult_price'] !== null)<div class="muted">× {{ $fmt($line['adult_price']) }}</div>@endif</td>
                @if ($priced)<td class="text-right"><b>{{ $line['line_total'] !== null ? $fmt($line['line_total']) : 'On request' }}</b></td>@endif
              @endif
            </tr>
          @endforeach
        </tbody>
        @if (! empty($k['quantities']))
          <tfoot><tr>
            <td><b>Total</b> <span class="muted">({{ $k['quantities']['total'] }} items)</span></td>
            <td class="text-right"><b>{{ $k['quantities']['kids'] }}</b></td>
            <td class="text-right"><b>{{ $k['quantities']['adult'] }}</b></td>
            @if ($priced)<td class="text-right"><b style="font-size:16px">{{ $fmt($inquiry->estimated_total) }}</b><div class="muted">estimate</div></td>@endif
          </tr></tfoot>
        @endif
      </table></div>
    @endif

    <dl class="dl mb-3">
      @if (! empty($k['request']))
        <dt>Players</dt><dd>{{ $k['request']['quantity'] }}</dd>
      @endif
      @if (! empty($k['vote']))
        <dt>Designs to vote on</dt><dd><b>{{ $k['vote']['design_count'] }}</b></dd>
        <dt>Voting closes</dt><dd>{{ \Illuminate\Support\Carbon::parse($k['vote']['deadline'])->format('l j F Y') }} <span class="muted">({{ \Illuminate\Support\Carbon::parse($k['vote']['deadline'])->endOfDay()->diffForHumans() }})</span></dd>
        <dt>Expected voters</dt><dd>{{ $k['vote']['voters'] ?? '—' }}</dd>
      @endif
      @if (array_key_exists('primary', $design))<dt>Main colour</dt><dd>{!! $swatch($design['primary']) !!}</dd>@endif
      @if (array_key_exists('secondary', $design))<dt>Second colour</dt><dd>{!! $swatch($design['secondary']) !!}</dd>@endif
      @if (array_key_exists('accent', $design))<dt>Trim colour</dt><dd>{!! $swatch($design['accent']) !!}</dd>@endif
      @if (! empty($design['pattern']))<dt>Style</dt><dd>{{ $design['pattern'] }}</dd>@endif
      @if (array_key_exists('player_names', $design))
        <dt>Personalisation</dt><dd>{{ collect(['Player names' => $design['player_names'], 'Shirt numbers' => $design['player_numbers'] ?? false])->filter()->keys()->implode(', ') ?: 'None' }}</dd>
      @endif
      @if (isset($k['logos']))
        <dt>Logo positions</dt><dd>{{ implode(', ', $k['logos']['positions'] ?? []) ?: '—' }}</dd>
        <dt>Crest</dt><dd>{{ ! empty($k['logos']['design_crest']) ? 'Customer would like us to design a crest' : (collect($files)->contains('kind', 'Club crest') ? 'Uploaded' : 'Not supplied') }}</dd>
        @if (! empty($k['logos']['notes']))<dt>Logo notes</dt><dd>{{ $k['logos']['notes'] }}</dd>@endif
      @endif
      @if (! empty($k['required_by']))<dt>Needed by</dt><dd><b>{{ \Illuminate\Support\Carbon::parse($k['required_by'])->format('j F Y') }}</b></dd>@endif
    </dl>

    @if ($files)
      <div class="label">Uploaded files ({{ count($files) }})</div>
      <div class="stack" style="gap:8px">
        @foreach ($files as $i => $file)
          <div class="flex" style="border:1px solid var(--line);border-radius:10px;padding:10px">
            @if (\App\Models\Enquiry::isImagePath($file['path']))
              <a href="{{ route('admin.inquiries.file', [$inquiry, $i, 'inline' => 1]) }}" target="_blank" rel="noopener"><img class="thumb lg" src="{{ route('admin.inquiries.file', [$inquiry, $i, 'inline' => 1]) }}" alt="{{ $file['kind'] }}" style="object-fit:contain;background:#f4f5f8"></a>
            @else
              <span class="thumb-ph" style="width:64px;height:64px"><x-admin.icon name="paperclip" /></span>
            @endif
            <div class="grow"><b class="truncate" style="display:block">{{ $file['name'] }}</b><span class="muted">{{ $file['kind'] }}</span></div>
            <a class="btn btn-secondary btn-sm" href="{{ route('admin.inquiries.file', [$inquiry, $i]) }}"><x-admin.icon name="download" size="sm" /> Download</a>
          </div>
        @endforeach
      </div>
    @endif
  </div>
</div>
