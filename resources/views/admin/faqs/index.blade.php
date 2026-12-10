@extends('admin.layouts.app')
@section('title', 'FAQs')

@section('content')
<div class="page-head">
  <div><h1>FAQs</h1><p>Shown at <a class="link" href="{{ route('faq') }}" target="_blank" rel="noopener">/faq</a> with FAQ schema markup, and linked from the menu and footer once at least one is active. Drag to reorder.</p></div>
  <div class="actions"><a class="btn btn-primary" href="{{ route('admin.faqs.create') }}"><x-admin.icon name="plus" size="sm" /> Add FAQ</a></div>
</div>
<div class="card">
  @if ($faqs->isEmpty())
    @include('admin.partials.empty', ['icon' => 'help', 'title' => 'No FAQs yet', 'action' => '<a class="btn btn-primary" href="'.route('admin.faqs.create').'">Add FAQ</a>'])
  @else
  <div class="table-wrap"><table class="table">
    <thead><tr><th style="width:44px"></th><th>Question</th><th>Group</th><th>Status</th><th class="actions"><span class="sr-only">Actions</span></th></tr></thead>
    <tbody data-sortable="{{ route('admin.faqs.reorder') }}">@foreach ($faqs as $faq)
      <tr data-id="{{ $faq->id }}">
        <td><span class="drag"><x-admin.icon name="grip" size="sm" /></span></td>
        <td><a class="t-title" href="{{ route('admin.faqs.edit', $faq) }}">{{ $faq->question }}</a><div class="t-sub truncate" style="max-width:520px">{{ \Illuminate\Support\Str::limit(strip_tags($faq->answer), 110) }}</div></td>
        <td>{{ $faq->group ?: 'General' }}</td>
        <td>{!! $faq->is_active ? '<span class="badge tone-green">Active</span>' : '<span class="badge tone-gray">Hidden</span>' !!}</td>
        <td class="actions"><a class="btn btn-secondary btn-sm" href="{{ route('admin.faqs.edit', $faq) }}">Edit</a>
          <form method="POST" action="{{ route('admin.faqs.destroy', $faq) }}" data-confirm="This question will be removed from the FAQ page." data-confirm-title="Delete FAQ?">@csrf @method('DELETE')<button class="btn btn-ghost btn-icon btn-sm" type="submit" title="Delete"><x-admin.icon name="trash" size="sm" /></button></form></td>
      </tr>
    @endforeach</tbody>
  </table></div>
  @endif
</div>
@endsection
