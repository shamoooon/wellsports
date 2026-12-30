{{-- "Request Designs": our designers create concepts for the club. --}}
@php
  $m = 'request';
  $isOld = old('mode') === $m;
  $o = fn ($k, $d = null) => $isOld ? old($k, $d) : $d;
  $e = fn ($k) => $isOld ? $errors->first($k) : null;
  $info = $kb['request'] ?? [];
@endphp
<form class="kb-panel" id="kb-panel-request" role="tabpanel" aria-labelledby="kb-tab-request" data-kb-panel="request" data-kb-simple
  action="{{ route('kit-builder.store') }}" method="POST" enctype="multipart/form-data" @if ($mode !== 'request') hidden @endif>
  @csrf
  <input type="hidden" name="mode" value="request">
  <h2 class="kb-title">{{ $info['title'] ?? 'Request designs' }}</h2>
  @if (filled($info['intro'] ?? null))<p class="kb-intro">{{ $info['intro'] }}</p>@endif

  <div class="kb-box kb-narrow">
    <h3 class="kb-sub">Your kit</h3>
    <div class="kb-fields">
      <div class="kb-field">
        <label for="request-sport">Sport <b>*</b></label>
        <select id="request-sport" name="sport_id" required class="{{ $e('sport_id') ? 'kb-invalid' : '' }}" data-sport-select>
          <option value="">Select your sport</option>
          @foreach ($sports as $sport)<option value="{{ $sport->id }}" @selected((int) $o('sport_id', $preSport) === $sport->id)>{{ $sport->name }}</option>@endforeach
          @foreach (['training_wear' => 'Training Wear', 'rashguard' => 'Rashguard', 'singlet' => 'Singlet', 'tank_top' => 'Tank Top', 'running_shorts' => 'Running Shorts', 'polo_shirts' => 'Polo Shirts', 'oversize_t_shirt' => 'Oversize T-Shirt', 'sports_socks' => 'Sports Socks'] as $extraKey => $extraLabel)
            <option value="{{ $extraKey }}" @selected($o('sport_id') === $extraKey)>{{ $extraLabel }}</option>
          @endforeach
        </select>
        @if ($e('sport_id'))<p class="kb-error">{{ $e('sport_id') }}</p>@endif
      </div>
      <div class="kb-field">
        <label for="request-quantity">Roughly how many players? <b>*</b></label>
        <input id="request-quantity" name="quantity" value="{{ $o('quantity') }}" required maxlength="80" placeholder="e.g. 20 adults, 15 juniors" class="{{ $e('quantity') ? 'kb-invalid' : '' }}">
        @if ($e('quantity'))<p class="kb-error">{{ $e('quantity') }}</p>@endif
      </div>
      <div class="kb-field kb-full">
        <span class="kb-label">Which kit are you interested in? <span class="kb-opt">(optional)</span></span>
        <div class="kb-chips" data-kit-chips>
          @foreach ($groups->flatMap->options->reject(fn ($opt) => in_array($opt->slug, ['jersey', 'shorts', 'kit-soccer-jersey', 'kit-football-shorts'], true) || in_array(strtolower(trim($opt->name)), ['jersey', 'shorts', 'soccer jersey', 'football shorts'], true)) as $option)
            <label class="kb-chip" data-sports="{{ implode(',', $option->sports->modelKeys()) }}"><input type="checkbox" name="kits[]" value="{{ $option->id }}" @checked(in_array($option->id, array_map('intval', (array) $o('kits', [])), true))><span>{{ $option->name }}</span></label>
          @endforeach
        </div>
      </div>
      @foreach (['primary_colour' => 'Main colour', 'secondary_colour' => 'Second colour'] as $field => $label)
        <div class="kb-field">
          <label for="request-{{ $field }}">{{ $label }} <span class="kb-opt">(optional)</span></label>
          <div class="kb-colour-inline"><input type="color" id="request-{{ $field }}" data-optional-colour value="{{ $o($field) ?: '#ffffff' }}"><input type="hidden" name="{{ $field }}" value="{{ $o($field) }}"><span data-colour-text>{{ $o($field) ?: 'Not set' }}</span></div>
        </div>
      @endforeach
      <div class="kb-field kb-full">
        <label for="request-ideas">Tell us your ideas <b>*</b></label>
        <textarea id="request-ideas" name="ideas" rows="4" required maxlength="3000" placeholder="Club colours, styles you like, sponsors, anything you want on the kit…" class="{{ $e('ideas') ? 'kb-invalid' : '' }}">{{ $o('ideas') }}</textarea>
        @if ($e('ideas'))<p class="kb-error">{{ $e('ideas') }}</p>@endif
      </div>
      <div class="kb-field kb-full">
        <span class="kb-label">Crest, logos or inspiration <span class="kb-opt">(up to 6 files)</span></span>
        <label class="kb-drop">
          <input type="file" name="inspiration[]" multiple accept=".jpg,.jpeg,.png,.webp,.svg,.pdf,.ai,.eps" data-file-preview data-max-files="6">
          <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 16V4m0 0l-4 4m4-4l4 4M4 16v3a1 1 0 001 1h14a1 1 0 001-1v-3"/></svg>
          <span class="kb-drop-t">Upload files</span>
          <span class="kb-drop-s">PNG, JPG, SVG, PDF, AI or EPS · up to 10 MB each</span>
          <span class="kb-files" data-file-list></span>
        </label>
        @foreach ($isOld ? $errors->get('inspiration*') : [] as $messages)<p class="kb-error">{{ $messages[0] }}</p>@endforeach
      </div>
      <div class="kb-field">
        <label for="request-required-by">Needed by <span class="kb-opt">(optional)</span></label>
        <input id="request-required-by" type="date" name="required_by" value="{{ $o('required_by') }}" min="{{ now()->addDay()->toDateString() }}" class="{{ $e('required_by') ? 'kb-invalid' : '' }}">
        @if ($e('required_by'))<p class="kb-error">{{ $e('required_by') }}</p>@endif
      </div>
    </div>
  </div>

  <div class="kb-box kb-narrow mt-lg">
    <h3 class="kb-sub">Your details</h3>
    @include('partials.kit-builder.contact')
  </div>

  <div class="kb-bar kb-bar-single">
    <button type="submit" class="kb-btn kb-btn-primary"><span>Request my designs</span><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 12h14m-5-5l5 5-5 5"/></svg></button>
  </div>
</form>
