@extends('emails.layout')
@section('body')
  <div style="white-space:pre-line">{{ $body }}</div>
  <p style="margin-top:22px">{{ $senderName }}<br>{{ config('wellsports.brand.name') }}</p>
  <p style="margin-top:22px;font-size:12px;color:#a1a1aa">Re: your enquiry {{ $enquiry->reference() }}</p>
@endsection
