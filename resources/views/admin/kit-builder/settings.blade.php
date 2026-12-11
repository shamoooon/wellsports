@extends('admin.layouts.app')
@section('title', 'Kit builder settings')

@section('content')
@php
  $tabNames = ['design' => 'Design yourself (5-step builder)', 'request' => 'Request designs', 'vote' => 'Club vote'];
  $stepNames = ['sport' => '1 · Sport', 'kit' => '2 · Kit', 'logos' => '3 · Logos', 'playing_kit' => '4 · Playing kit', 'confirm' => '5 · Confirm'];
  $colours = old('colours', $kb['colours'] ?? []);
@endphp
<div class="page-head">
  <div><h1>Kit builder settings</h1><p>Everything on the public <a class="link" href="{{ route('kit-builder') }}" target="_blank" rel="noopener">/design-your-kit</a> page: tabs, sign-in notice, step names, colours, logo positions and styles. Kit cards are managed under <a class="link" href="{{ route('admin.kit-builder.options.index') }}">Kit options</a>.</p></div>
  <div class="actions">
    <a class="btn btn-secondary" href="{{ route('kit-builder') }}" target="_blank" rel="noopener"><x-admin.icon name="external" size="sm" /> View builder</a>
    <button class="btn btn-primary" type="submit" form="kb-settings"><x-admin.icon name="check" size="sm" /> Save settings</button>
  </div>
</div>

<form id="kb-settings" method="POST" action="{{ route('admin.kit-builder.settings.update') }}">
  @csrf @method('PUT')
  <div class="grid g-main">
    <div class="stack">

      <div class="card"><div class="card-head"><div><h3>Tabs</h3><p>The switcher at the top of the page. Switch a tab off to hide it.</p></div></div><div class="card-body">
        @error('tabs')<div class="error mb-2">{{ $message }}</div>@enderror
        @foreach ($tabNames as $key => $name)
          <div class="form-grid" style="grid-template-columns:1.2fr 1fr .6fr;align-items:end;{{ $loop->first ? '' : 'margin-top:14px' }}">
            <div class="field">
              <input type="hidden" name="tabs[{{ $key }}][enabled]" value="0">
              <label class="check" style="height:38px"><input type="checkbox" name="tabs[{{ $key }}][enabled]" value="1" @checked(old("tabs.$key.enabled", $kb['tabs'][$key]['enabled'] ?? true))> <b>{{ $name }}</b></label>
            </div>
            <div class="field"><label for="tab-{{ $key }}">Label</label><input class="input @error("tabs.$key.label") is-invalid @enderror" id="tab-{{ $key }}" name="tabs[{{ $key }}][label]" value="{{ old("tabs.$key.label", $kb['tabs'][$key]['label'] ?? '') }}" required maxlength="40"></div>
            <div class="field"><label for="badge-{{ $key }}">Badge</label><input class="input" id="badge-{{ $key }}" name="tabs[{{ $key }}][badge]" value="{{ old("tabs.$key.badge", $kb['tabs'][$key]['badge'] ?? '') }}" maxlength="12" placeholder="NEW"></div>
          </div>
        @endforeach
      </div></div>

      <div class="card"><div class="card-head"><div><h3>Sign-in notice</h3><p>The dismissible box under the tabs: <i>“Already have a club account? <u>Sign in</u> and add designs from your Kit page.”</i></p></div></div><div class="card-body">
        @include('admin.partials.status-toggle', ['name' => 'notice[enabled]', 'label' => 'Show the notice', 'checked' => old('notice.enabled', $kb['notice']['enabled'] ?? true)])
        <div class="form-grid mt-2">
          <div class="field"><label for="notice-text">Text before the link</label><input class="input" id="notice-text" name="notice[text]" value="{{ old('notice.text', $kb['notice']['text'] ?? '') }}" maxlength="200"></div>
          <div class="field"><label for="notice-link-text">Link text</label><input class="input" id="notice-link-text" name="notice[link_text]" value="{{ old('notice.link_text', $kb['notice']['link_text'] ?? '') }}" maxlength="40"></div>
          <div class="field"><label for="notice-link-url">Link URL</label><input class="input" id="notice-link-url" name="notice[link_url]" value="{{ old('notice.link_url', $kb['notice']['link_url'] ?? '') }}" maxlength="255" placeholder="https:// or /page or #enquiry"></div>
          <div class="field"><label for="notice-suffix">Text after the link</label><input class="input" id="notice-suffix" name="notice[suffix]" value="{{ old('notice.suffix', $kb['notice']['suffix'] ?? '') }}" maxlength="200"></div>
        </div>
      </div></div>

      <div class="card"><div class="card-head"><div><h3>Design-yourself steps</h3><p>The progress bar label and the heading shown on each step.</p></div></div><div class="card-body">
        @foreach ($stepNames as $key => $name)
          <div class="section-title" style="{{ $loop->first ? '' : 'margin-top:18px' }}">{{ $name }}</div>
          <div class="form-grid" style="grid-template-columns:.6fr 1.4fr">
            <div class="field"><label for="step-{{ $key }}-label">Progress label</label><input class="input @error("steps.$key.label") is-invalid @enderror" id="step-{{ $key }}-label" name="steps[{{ $key }}][label]" value="{{ old("steps.$key.label", $kb['steps'][$key]['label'] ?? '') }}" required maxlength="30"></div>
            <div class="field"><label for="step-{{ $key }}-title">Heading</label><input class="input @error("steps.$key.title") is-invalid @enderror" id="step-{{ $key }}-title" name="steps[{{ $key }}][title]" value="{{ old("steps.$key.title", $kb['steps'][$key]['title'] ?? '') }}" required maxlength="120"></div>
            <div class="field full"><label for="step-{{ $key }}-intro">Intro text <span class="opt">— optional</span></label><input class="input" id="step-{{ $key }}-intro" name="steps[{{ $key }}][intro]" value="{{ old("steps.$key.intro", $kb['steps'][$key]['intro'] ?? '') }}" maxlength="500"></div>
          </div>
        @endforeach
      </div></div>

      <div class="card"><div class="card-head"><div><h3>Colour palette</h3><p>Swatches customers pick from in the “Playing kit” step. They can also choose any custom colour.</p></div></div><div class="card-body">
        <div class="repeater" data-repeater data-max="40" data-next="{{ count($colours) }}">
          <div data-repeater-list>
            @foreach (array_values($colours) as $i => $c)
              <div class="r-row inline" data-row style="--cols:2">
                <input class="input" name="colours[{{ $i }}][name]" value="{{ $c['name'] ?? '' }}" placeholder="Colour name" maxlength="40" aria-label="Colour name">
                <input class="input" type="color" name="colours[{{ $i }}][hex]" value="{{ $c['hex'] ?? '#000000' }}" style="padding:3px;height:38px" aria-label="Colour">
                <button class="btn btn-ghost btn-icon btn-sm" type="button" data-repeater-remove aria-label="Remove colour"><x-admin.icon name="trash" size="sm" /></button>
              </div>
            @endforeach
          </div>
          <template>
            <div class="r-row inline" data-row style="--cols:2">
              <input class="input" name="colours[__INDEX__][name]" placeholder="Colour name" maxlength="40" aria-label="Colour name">
              <input class="input" type="color" name="colours[__INDEX__][hex]" value="#000000" style="padding:3px;height:38px" aria-label="Colour">
              <button class="btn btn-ghost btn-icon btn-sm" type="button" data-repeater-remove aria-label="Remove colour"><x-admin.icon name="trash" size="sm" /></button>
            </div>
          </template>
          <button class="btn btn-secondary btn-sm r-add" type="button" data-repeater-add><x-admin.icon name="plus" size="sm" /> Add colour</button>
        </div>
      </div></div>

      <div class="card"><div class="card-head"><div><h3>Logos &amp; styles</h3></div></div><div class="card-body"><div class="form-grid">
        <div class="field"><label for="logo_positions">Logo positions</label><textarea class="textarea" id="logo_positions" name="logo_positions" rows="8">{{ old('logo_positions', implode("\n", $kb['logo_positions'] ?? [])) }}</textarea><div class="help">One per line. Shown as tick-boxes in the “Logos” step.</div></div>
        <div class="field"><label for="patterns">Kit styles</label><textarea class="textarea" id="patterns" name="patterns" rows="8">{{ old('patterns', implode("\n", $kb['patterns'] ?? [])) }}</textarea><div class="help">One per line. Plain, Stripes, Pinstripes, Hoops, Sash, Halves, Chevron and Gradient are drawn on the live kit preview.</div></div>
      </div></div></div>

      <div class="card"><div class="card-head"><div><h3>Request designs &amp; Club vote tabs</h3></div></div><div class="card-body"><div class="form-grid">
        <div class="field"><label for="request_title">“Request designs” heading</label><input class="input" id="request_title" name="request_title" value="{{ old('request_title', $kb['request']['title'] ?? '') }}" required maxlength="120"></div>
        <div class="field"><label for="vote_title">“Club vote” heading</label><input class="input" id="vote_title" name="vote_title" value="{{ old('vote_title', $kb['vote']['title'] ?? '') }}" required maxlength="120"></div>
        <div class="field"><label for="request_intro">Intro</label><textarea class="textarea" id="request_intro" name="request_intro" rows="3" maxlength="600">{{ old('request_intro', $kb['request']['intro'] ?? '') }}</textarea></div>
        <div class="field"><label for="vote_intro">Intro</label><textarea class="textarea" id="vote_intro" name="vote_intro" rows="3" maxlength="600">{{ old('vote_intro', $kb['vote']['intro'] ?? '') }}</textarea></div>
      </div></div></div>
    </div>

    <div class="stack sticky">
      <div class="card"><div class="card-head"><h3>Page</h3></div><div class="card-body">
        @include('admin.partials.status-toggle', ['name' => 'enabled', 'label' => 'Kit builder is live', 'help' => 'Off hides the page and its menu link.', 'checked' => old('enabled', $kb['enabled'] ?? true)])
        <div class="field mt-2"><label for="nav_label">Menu label</label><input class="input @error('nav_label') is-invalid @enderror" id="nav_label" name="nav_label" value="{{ old('nav_label', $kb['nav_label'] ?? '') }}" required maxlength="40"></div>
        <div class="field mt-2"><label for="page_title">Page title (SEO)</label><input class="input @error('page_title') is-invalid @enderror" id="page_title" name="page_title" value="{{ old('page_title', $kb['page_title'] ?? '') }}" required maxlength="120"></div>
        <div class="field mt-2"><label for="meta_description">Meta description</label><textarea class="textarea" id="meta_description" name="meta_description" rows="3" maxlength="320">{{ old('meta_description', $kb['meta_description'] ?? '') }}</textarea></div>
        <div class="field mt-2"><label for="success_message">Thank-you message</label><textarea class="textarea @error('success_message') is-invalid @enderror" id="success_message" name="success_message" rows="3" required maxlength="500">{{ old('success_message', $kb['success_message'] ?? '') }}</textarea></div>
      </div></div>

      <div class="card"><div class="card-head"><h3>Look &amp; prices</h3></div><div class="card-body">
        <div class="form-grid">
          <div class="field"><label for="accent_color">Accent colour</label><input class="input @error('accent_color') is-invalid @enderror" type="color" id="accent_color" name="accent_color" value="{{ old('accent_color', $kb['accent_color'] ?? '#2453c7') }}" style="padding:3px;height:38px">@error('accent_color')<div class="error">{{ $message }}</div>@enderror</div>
          <div class="field"><label for="eco_color">Eco colour</label><input class="input @error('eco_color') is-invalid @enderror" type="color" id="eco_color" name="eco_color" value="{{ old('eco_color', $kb['eco_color'] ?? '#3d7a1c') }}" style="padding:3px;height:38px">@error('eco_color')<div class="error">{{ $message }}</div>@enderror</div>
        </div>
        <div class="mt-2">
          @include('admin.partials.status-toggle', ['name' => 'show_prices', 'label' => 'Show prices & estimated totals', 'checked' => old('show_prices', $kb['show_prices'] ?? true)])
        </div>
        <div class="form-grid mt-2">
          <div class="field"><label for="currency">Currency symbol</label><input class="input" id="currency" name="currency" value="{{ old('currency', $kb['currency'] ?? '£') }}" required maxlength="4"></div>
          <div class="field"><label for="price_prefix">Price prefix</label><input class="input" id="price_prefix" name="price_prefix" value="{{ old('price_prefix', $kb['price_prefix'] ?? 'From') }}" maxlength="20"></div>
          <div class="field"><label for="kids_label">Kids label</label><input class="input" id="kids_label" name="kids_label" value="{{ old('kids_label', $kb['kids_label'] ?? 'Kids') }}" required maxlength="20"></div>
          <div class="field"><label for="adult_label">Adult label</label><input class="input" id="adult_label" name="adult_label" value="{{ old('adult_label', $kb['adult_label'] ?? 'Adult') }}" required maxlength="20"></div>
        </div>
      </div></div>
    </div>
  </div>
</form>
@endsection
