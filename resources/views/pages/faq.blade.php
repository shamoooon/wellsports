@extends('layouts.app')

@section('content')
  @include('partials.page-head', ['crumbs' => ['FAQs' => null], 'eyebrow' => 'Help', 'title' => 'Frequently asked questions', 'intro' => 'Everything you need to know about ordering custom teamwear.'])

  <section class="article">
    <div class="wrap narrow">
      @forelse ($groups as $group => $faqs)
        @if ($groups->count() > 1)<h2 class="faq-group disp">{{ $group }}</h2>@endif
        <div class="faqs">
          @foreach ($faqs as $faq)
            <details class="faq" @if ($loop->parent->first && $loop->first) open @endif>
              <summary>{{ $faq->question }}<i aria-hidden="true"></i></summary>
              <div class="prose">{!! render_markdown($faq->answer) !!}</div>
            </details>
          @endforeach
        </div>
      @empty
        <div class="empty-state"><h3 class="disp">No questions yet</h3><p>Get in touch and we will help.</p></div>
      @endforelse
      <div class="article-cta">
        <span>Still have a question?</span>
        <a class="btn" href="{{ site_link('#enquiry') }}">Contact us <svg><use href="#arr"/></svg></a>
      </div>
    </div>
  </section>
@endsection
