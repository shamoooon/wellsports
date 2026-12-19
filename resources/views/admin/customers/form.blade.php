@extends('admin.layouts.app')
@section('title', 'Edit '.$customer->name)

@section('content')
<div class="crumb"><a href="{{ route('admin.customers.index') }}">Customers</a> <x-admin.icon name="chevron-right" size="sm" /> <a href="{{ route('admin.customers.show', $customer) }}">{{ $customer->name }}</a> <x-admin.icon name="chevron-right" size="sm" /> Edit</div>
<div class="page-head"><h1>Edit customer</h1></div>
<form method="POST" action="{{ route('admin.customers.update', $customer) }}" class="card" style="max-width:860px">
  @csrf @method('PUT')
  <div class="card-body"><div class="form-grid">
    @foreach ([['name', 'Full name', 'text', true], ['email', 'Email', 'email', true], ['company', 'Company / club', 'text', false], ['phone', 'Phone', 'tel', false], ['country', 'Country', 'text', false], ['website', 'Website', 'url', false]] as [$f, $label, $type, $req])
      <div class="field">
        <label for="{{ $f }}">{{ $label }} @if ($req)<span class="req">*</span>@endif</label>
        <input class="input @error($f) is-invalid @enderror" id="{{ $f }}" name="{{ $f }}" type="{{ $type }}" value="{{ old($f, $customer->$f) }}" @required($req)>
        @error($f)<div class="error">{{ $message }}</div>@enderror
      </div>
    @endforeach
    <div class="field full"><label for="address">Address</label><textarea class="textarea" id="address" name="address" rows="3">{{ old('address', $customer->address) }}</textarea></div>
    <div class="field full"><label for="notes">Internal notes</label><textarea class="textarea" id="notes" name="notes" rows="4">{{ old('notes', $customer->notes) }}</textarea></div>
  </div></div>
  <div class="card-foot"><a class="btn btn-secondary" href="{{ route('admin.customers.show', $customer) }}">Cancel</a><button class="btn btn-primary" type="submit">Save customer</button></div>
</form>
@endsection
