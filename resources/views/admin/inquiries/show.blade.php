@extends('admin.layouts.app')
@section('title', $inquiry->reference())

@section('content')
@php
  $brand = config('wellsports.brand.name');
  $templates = [
    'Thank you — quote to follow' => "Hi {$inquiry->name},\n\nThank you for your enquiry about ".($inquiry->product?->name ?? 'custom teamwear')." for {$inquiry->club}. We are preparing your quotation now and will send it over shortly.\n\nIf you have artwork, colours or a size breakdown, just reply to this email.",
    'Request more details' => "Hi {$inquiry->name},\n\nThanks for getting in touch. To prepare an accurate quote, could you confirm:\n\n- The size breakdown\n- Your preferred colours\n- Any crest or sponsor artwork\n- Your delivery date\n\nThank you.",
    'Sample is on the way' => "Hi {$inquiry->name},\n\nGood news — your sample is being prepared and we will confirm dispatch details shortly.",
  ];
@endphp
<div class="crumb"><a href="{{ route('admin.inquiries.index') }}">Inquiries</a> <x-admin.icon name="chevron-right" size="sm" /> {{ $inquiry->reference() }}</div>
<div class="page-head">
  <div>
    <h1>{{ $inquiry->name }} <span class="muted" style="font-weight:500">· {{ $inquiry->club }}</span></h1>
    <p><span class="badge tone-{{ $inquiry->statusTone() }}">{{ $inquiry->statusLabel() }}</span> &nbsp;{{ $inquiry->typeLabel() }} · received {{ $inquiry->created_at->format('j M Y, H:i') }} ({{ $inquiry->created_at->diffForHumans() }})</p>
  </div>
  <div class="actions">
    @if ($prev)<a class="btn btn-secondary btn-icon" href="{{ route('admin.inquiries.show', $prev) }}" title="Newer inquiry"><x-admin.icon name="chevron-left" size="sm" /></a>@endif
    @if ($next)<a class="btn btn-secondary btn-icon" href="{{ route('admin.inquiries.show', $next) }}" title="Older inquiry"><x-admin.icon name="chevron-right" size="sm" /></a>@endif
    <a class="btn btn-secondary" href="mailto:{{ $inquiry->email }}"><x-admin.icon name="mail" size="sm" /> Email client</a>
    <form method="POST" action="{{ route('admin.inquiries.destroy', $inquiry) }}" data-confirm="{{ $inquiry->reference() }} and its attachments will be permanently deleted." data-confirm-title="Delete inquiry?">@csrf @method('DELETE')<button class="btn btn-danger" type="submit"><x-admin.icon name="trash" size="sm" /> Delete</button></form>
  </div>
</div>

<div class="grid g-main">
  <div class="stack">
    @if ($inquiry->isKitRequest())
      @include('admin.inquiries.kit-config')
    @endif
    <div class="card">
      <div class="card-head"><h3>Request</h3>@if ($inquiry->product)<a class="link" href="{{ route('admin.products.edit', $inquiry->product) }}">Open product →</a>@endif</div>
      <div class="card-body">
        @if ($inquiry->product)
          <div class="flex mb-3">
            @if ($inquiry->product->image_url)<img class="thumb lg" src="{{ $inquiry->product->image_url }}" alt="">@endif
            <div><b>{{ $inquiry->product->name }}</b><div class="muted">{{ $inquiry->product->sku ?: 'Product RFQ' }}@if ($inquiry->product->moq) · MOQ {{ $inquiry->product->moq }}@endif</div></div>
          </div>
        @endif
        <dl class="dl mb-3">
          @if ($inquiry->sport)<dt>Sport / product</dt><dd>{{ $inquiry->sport }}</dd>@endif
          <dt>Quantity</dt><dd><b>{{ $inquiry->quantity }}</b></dd>
          @if ($inquiry->estimated_total !== null)<dt>Estimated total</dt><dd><b>{{ \App\Models\KitOption::money($inquiry->estimated_total) }}</b></dd>@endif
          @if ($inquiry->shipping_option)
            <dt>Order type</dt><dd>{{ $inquiry->shippingLabel() ?? $inquiry->shipping_option }} — shipping {{ config('wellsports.shipping_options.'.$inquiry->shipping_option.'.currency', '$') }}{{ $inquiry->shipping_sale_price }} <span class="muted" style="text-decoration:line-through">{{ config('wellsports.shipping_options.'.$inquiry->shipping_option.'.currency', '$') }}{{ $inquiry->shipping_regular_price }}</span></dd>
          @endif
          <dt>Consent</dt><dd>{{ $inquiry->consent_accepted ? 'Agreed to be contacted' : 'Not given' }}</dd>
        </dl>
        <div class="label">Message</div>
        <div class="msg">{{ $inquiry->details }}</div>

        @if (! $inquiry->isKitRequest() && $inquiry->kitFiles())
          <div class="label mt-3">Attachments ({{ count($inquiry->kitFiles()) }})</div>
          @foreach ($inquiry->kitFiles() as $index => $file)
            <div class="flex" style="border:1px solid var(--line);border-radius:10px;padding:10px;margin-bottom:6px">
              <span class="thumb-ph" style="width:40px;height:40px"><x-admin.icon name="paperclip" /></span>
              <div class="grow"><b class="truncate" style="display:block">{{ $file['name'] }}</b><span class="muted">{{ $file['kind'] }}</span></div>
              <a class="btn btn-secondary btn-sm" href="{{ route('admin.inquiries.file', [$inquiry, $index]) }}"><x-admin.icon name="download" size="sm" /> Download</a>
            </div>
          @endforeach
        @endif

        @if ($inquiry->artwork_path)
          <div class="label mt-3">Attachment</div>
          <div class="flex" style="border:1px solid var(--line);border-radius:10px;padding:10px">
            @if ($inquiry->artworkIsImage())<img class="thumb lg" src="{{ route('admin.inquiries.attachment', $inquiry) }}" alt="Artwork">@else<span class="thumb-ph" style="width:64px;height:64px"><x-admin.icon name="paperclip" /></span>@endif
            <div class="grow"><b class="truncate" style="display:block">{{ $inquiry->artworkName() }}</b><span class="muted">Customer artwork</span></div>
            <a class="btn btn-secondary btn-sm" href="{{ route('admin.inquiries.attachment', $inquiry) }}"><x-admin.icon name="download" size="sm" /> Download</a>
          </div>
        @endif
      </div>
    </div>

    <div class="card" data-tabs-scope>
      <div class="card-head" style="padding-bottom:0;border:0">
        <div class="tabs-bar" data-tabs style="margin:0;width:100%">
          <button type="button" data-tab="reply"><x-admin.icon name="send" size="sm" /> Reply by email</button>
          <button type="button" data-tab="note"><x-admin.icon name="note" size="sm" /> Internal note</button>
        </div>
      </div>
      <div class="card-body" data-tab-panel="reply">
        <form method="POST" action="{{ route('admin.inquiries.reply', $inquiry) }}">
          @csrf
          <div class="form-grid">
            <div class="field full">
              <label for="subject">Subject</label>
              <input class="input @error('subject') is-invalid @enderror" id="subject" name="subject" value="{{ old('subject', 'Re: your '.strtolower($inquiry->typeLabel()).' — '.$brand.' ['.$inquiry->reference().']') }}" required>
            </div>
            <div class="field full">
              <div class="flex-between"><label for="reply-body">Message to {{ $inquiry->email }}</label>
                <select class="select" style="width:auto;height:30px;font-size:12.5px;margin-bottom:6px" data-template-target="#reply-body" aria-label="Insert template">
                  <option value="">Insert template…</option>
                  @foreach ($templates as $label => $text)<option value="{{ $text }}">{{ $label }}</option>@endforeach
                </select>
              </div>
              <textarea class="textarea @error('body') is-invalid @enderror" id="reply-body" name="body" rows="8" required>{{ old('body') }}</textarea>
              @error('body')<div class="error">{{ $message }}</div>@enderror
            </div>
          </div>
          <div class="flex-between mt-2">
            <label class="check"><input type="checkbox" name="mark_quoted" value="1"> Mark as “Quoted” after sending</label>
            <button class="btn btn-primary" type="submit"><x-admin.icon name="send" size="sm" /> Send reply</button>
          </div>
        </form>
      </div>
      <div class="card-body" data-tab-panel="note">
        <form method="POST" action="{{ route('admin.inquiries.note', $inquiry) }}">
          @csrf
          <div class="field"><label for="note-body">Note (visible to staff only)</label><textarea class="textarea" id="note-body" name="body" rows="4" required placeholder="Called the client, waiting for the size breakdown…"></textarea></div>
          <div class="flex-between mt-2"><span></span><button class="btn btn-secondary" type="submit"><x-admin.icon name="note" size="sm" /> Add note</button></div>
        </form>
      </div>
    </div>

    <div class="card">
      <div class="card-head"><h3>History</h3><span class="muted">{{ $inquiry->activities->count() }} events</span></div>
      <div class="card-body">
        <div class="timeline">
          @foreach ($inquiry->activities as $event)
            <div class="tl-item t-{{ $event->type }}">
              <span class="tl-dot"></span>
              <div class="tl-head"><span><b>{{ $event->title() }}</b> @if ($event->user)<span class="muted">by {{ $event->user->name }}</span>@endif</span><time datetime="{{ $event->created_at->toIso8601String() }}" title="{{ $event->created_at->format('j M Y H:i') }}">{{ $event->created_at->diffForHumans() }}</time></div>
              @if ($event->type === 'reply')
                <div class="tl-body box"><b>{{ $event->meta['subject'] ?? '' }}</b>
{{ $event->body }}</div>
              @elseif ($event->type === 'note')
                <div class="tl-body box">{{ $event->body }}</div>
              @elseif ($event->type !== 'created')
                <div class="tl-body">{{ $event->body }}</div>
              @endif
            </div>
          @endforeach
        </div>
      </div>
    </div>
  </div>

  <div class="stack sticky">
    <div class="card">
      <div class="card-head"><h3>Workflow</h3></div>
      <form class="card-body" method="POST" action="{{ route('admin.inquiries.update', $inquiry) }}">
        @csrf @method('PUT')
        <div class="field">
          <label for="status">Status</label>
          <select class="select" id="status" name="status">
            @foreach (config('admin.inquiry_statuses') as $k => $s)<option value="{{ $k }}" @selected($inquiry->status === $k)>{{ $s['label'] }}</option>@endforeach
          </select>
        </div>
        <div class="field mt-2">
          <label for="assigned_to">Assigned to</label>
          <select class="select" id="assigned_to" name="assigned_to">
            <option value="">Unassigned</option>
            @foreach ($staff as $s)<option value="{{ $s->id }}" @selected($inquiry->assigned_to == $s->id)>{{ $s->name }}{{ $s->is(auth()->user()) ? ' (me)' : '' }}</option>@endforeach
          </select>
        </div>
        <button class="btn btn-primary btn-block mt-2" type="submit">Update</button>
      </form>
    </div>

    <div class="card">
      <div class="card-head"><h3>Customer</h3>@if ($inquiry->customer && auth()->user()->can('customers.manage'))<a class="link" href="{{ route('admin.customers.show', $inquiry->customer) }}">Profile →</a>@endif</div>
      <div class="card-body">
        <div class="flex mb-2"><span class="avatar lg gray">{{ collect(explode(' ', $inquiry->name))->take(2)->map(fn ($p) => mb_substr($p, 0, 1))->implode('') }}</span><div><b>{{ $inquiry->name }}</b><div class="muted">{{ $inquiry->club }}</div></div></div>
        <dl class="dl" style="grid-template-columns:70px 1fr">
          <dt>Email</dt><dd><a class="link" href="mailto:{{ $inquiry->email }}">{{ $inquiry->email }}</a></dd>
          @if ($inquiry->phone)<dt>Phone</dt><dd><a class="link" href="tel:{{ preg_replace('/[^0-9+]/', '', $inquiry->phone) }}">{{ $inquiry->phone }}</a></dd>@endif
          @if ($inquiry->customer?->country)<dt>Country</dt><dd>{{ $inquiry->customer->country }}</dd>@endif
        </dl>
      </div>
      @if ($otherInquiries->isNotEmpty())
        <div class="card-body tight" style="border-top:1px solid var(--line)">
          <div class="section-title" style="padding:12px 20px 0">Other inquiries</div>
          @foreach ($otherInquiries as $o)
            <a class="list-row" href="{{ route('admin.inquiries.show', $o) }}"><span class="mono">{{ $o->reference() }}</span><span class="grow muted truncate">{{ $o->created_at->format('j M Y') }}</span><span class="badge tone-{{ $o->statusTone() }}">{{ $o->statusLabel() }}</span></a>
          @endforeach
        </div>
      @endif
    </div>
  </div>
</div>
@endsection
