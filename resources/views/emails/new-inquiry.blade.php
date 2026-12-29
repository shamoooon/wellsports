@extends('emails.layout')
@section('body')
  <h2 style="margin:0 0 6px;font-size:20px">New {{ $enquiry->typeLabel() }} — {{ $enquiry->reference() }}</h2>
  <p style="margin:0 0 18px;color:#52525b">Received {{ $enquiry->created_at->format('j M Y, H:i') }}</p>
  <table role="presentation" cellpadding="6" cellspacing="0" style="width:100%;font-size:14px;border-collapse:collapse">
    <tr><td style="color:#71717a;width:150px">Name</td><td>{{ $enquiry->name }}</td></tr>
    <tr><td style="color:#71717a">Email</td><td>{{ $enquiry->email }}</td></tr>
    @if ($enquiry->phone)<tr><td style="color:#71717a">Phone</td><td>{{ $enquiry->phone }}</td></tr>@endif
    <tr><td style="color:#71717a">Club / company</td><td>{{ $enquiry->club }}</td></tr>
    @if ($enquiry->product)<tr><td style="color:#71717a">Product</td><td>{{ $enquiry->product->name }}</td></tr>@endif
    @if ($enquiry->sport)<tr><td style="color:#71717a">Sport</td><td>{{ $enquiry->sport }}</td></tr>@endif
    <tr><td style="color:#71717a">Quantity</td><td>{{ $enquiry->quantity }}</td></tr>
    @if ($enquiry->estimated_total !== null)<tr><td style="color:#71717a">Estimated total</td><td><b>{{ \App\Models\KitOption::money($enquiry->estimated_total) }}</b></td></tr>@endif
    @if ($enquiry->shippingLabel())<tr><td style="color:#71717a">Shipping</td><td>{{ $enquiry->shippingLabel() }}</td></tr>@endif
    @if ($enquiry->isKitRequest())
      <tr><td style="color:#71717a">Uploaded files</td><td>{{ count($enquiry->kitFiles()) ? count($enquiry->kitFiles()).' (view in admin)' : 'None' }}</td></tr>
    @else
      <tr><td style="color:#71717a">Artwork</td><td>{{ $enquiry->artwork_path || $enquiry->kitFiles() ? 'Attached (view in admin)' : 'None' }}</td></tr>
    @endif
  </table>
  <p style="margin:18px 0 6px;color:#71717a;font-size:13px">Details</p>
  <div style="background:#fafafa;border:1px solid #eee;border-radius:8px;padding:14px;white-space:pre-line">{{ $enquiry->details }}</div>
  <p style="margin:24px 0 0"><a href="{{ route('admin.inquiries.show', $enquiry) }}" style="display:inline-block;background:#750505;color:#fff;text-decoration:none;padding:11px 20px;border-radius:6px;font-weight:bold">Open in admin panel</a></p>
@endsection
