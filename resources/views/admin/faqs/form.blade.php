@extends('admin.layouts.app')
@section('title', $faq->exists ? 'Edit FAQ' : 'New FAQ')

@section('content')
<div class="crumb"><a href="{{ route('admin.faqs.index') }}">FAQs</a> <x-admin.icon name="chevron-right" size="sm" /> {{ $faq->exists ? 'Edit' : 'New' }}</div>
<div class="page-head"><h1>{{ $faq->exists ? 'Edit FAQ' : 'New FAQ' }}</h1></div>
<form method="POST" action="{{ $faq->exists ? route('admin.faqs.update', $faq) : route('admin.faqs.store') }}" class="card" style="max-width:860px">
  @csrf @if ($faq->exists) @method('PUT') @endif
  <div class="card-body"><div class="form-grid">
    <div class="field full"><label for="question">Question <span class="req">*</span></label><input class="input @error('question') is-invalid @enderror" id="question" name="question" value="{{ old('question', $faq->question) }}" required>@error('question')<div class="error">{{ $message }}</div>@enderror</div>
    <div class="field full"><label for="answer">Answer <span class="req">*</span></label><textarea class="textarea @error('answer') is-invalid @enderror" id="answer" name="answer" rows="6" required>{{ old('answer', $faq->answer) }}</textarea><div class="help">Markdown supported.</div>@error('answer')<div class="error">{{ $message }}</div>@enderror</div>
    <div class="field"><label for="group">Group <span class="opt">— optional</span></label><input class="input" id="group" name="group" value="{{ old('group', $faq->group) }}" list="faq-groups" placeholder="e.g. Ordering, Delivery"><datalist id="faq-groups">@foreach ($groups as $g)<option value="{{ $g }}">@endforeach</datalist></div>
    <div class="field" style="align-self:end">@include('admin.partials.status-toggle', ['name' => 'is_active', 'label' => 'Active', 'checked' => old('is_active', $faq->is_active)])</div>
  </div></div>
  <div class="card-foot"><a class="btn btn-secondary" href="{{ route('admin.faqs.index') }}">Cancel</a><button class="btn btn-primary" type="submit">Save FAQ</button></div>
</form>
@endsection
