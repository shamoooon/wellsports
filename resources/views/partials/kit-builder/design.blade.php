{{-- "Design Yourself": the five-step kit builder wizard. --}}
@php
  $m = 'design';
  $isOld = old('mode') === $m;
  $o = fn ($k, $d = null) => $isOld ? old($k, $d) : $d;
  $e = fn ($k) => $isOld ? $errors->first($k) : null;
  $steps = $kb['steps'];
  $stepKeys = array_keys($steps);
  $selectedKits = array_map('intval', (array) $o('kits', []));
  $colours = collect($kb['colours'] ?? [])->filter(fn ($c) => preg_match('/^#[0-9a-f]{6}$/i', $c['hex'] ?? ''))->values();
  $allOptions = $groups->flatMap->options;
  $colourFields = [
    'primary_colour' => ['label' => 'Main colour', 'required' => true, 'default' => '#c8102e'],
    'secondary_colour' => ['label' => 'Second colour', 'required' => false, 'default' => '#750505'],
    'accent_colour' => ['label' => 'Trim / collar colour', 'required' => false, 'default' => '#750505'],
  ];
  // Server-side errors are mapped back to the step that owns the field.
  $errorStep = null;
  if ($isOld && $errors->any()) {
    $map = ['sport_id' => 'sport', 'kits' => 'kit', 'crest' => 'logos', 'sponsors' => 'logos',
            '_colour' => 'playing_kit', 'qty' => 'playing_kit', 'player_' => 'playing_kit'];
    $stepOf = function (string $key) use ($map) {
      foreach ($map as $needle => $step) { if (str_contains($key, $needle)) { return $step; } }
      return 'confirm';
    };
    $errorStep = collect($errors->keys())->map($stepOf)->sortBy(fn ($s) => array_search($s, $stepKeys))->first();
  }
@endphp
@if ($sports->isEmpty())
<div class="kb-panel" id="kb-panel-design" role="tabpanel" aria-labelledby="kb-tab-design" data-kb-panel="design" @if ($mode !== 'design') hidden @endif>
  <div class="kb-empty-card">
    <span class="kb-empty-ico" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M8 3L3 6l2 4 2-1v12h10V9l2 1 2-4-5-3c-.5 1.7-2 3-4 3S8.5 4.7 8 3z"/></svg></span>
    <h2 class="kb-title">The kit builder is coming soon</h2>
    <p class="kb-intro">We’re adding sports and kits to the online designer. In the meantime our designers can create your kit for you.</p>
    <div class="kb-empty-actions">
      @if ($tabs->has('request'))
        <button type="button" class="kb-btn kb-btn-primary" data-kb-switch="request">{{ $tabs['request']['label'] }}</button>
      @endif
      <a class="kb-btn kb-btn-ghost" href="{{ site_link('#enquiry') }}">Send us an enquiry</a>
    </div>
  </div>
</div>
@else
<form class="kb-panel" id="kb-panel-design" role="tabpanel" aria-labelledby="kb-tab-design" data-kb-panel="design" data-kb-wizard
  data-start-step="{{ $errorStep ?? ($preSport && ! $isOld ? 'kit' : 'sport') }}"
  action="{{ route('kit-builder.store') }}" method="POST" enctype="multipart/form-data" novalidate @if ($mode !== 'design') hidden @endif>
  @csrf
  <input type="hidden" name="mode" value="design">

  <ol class="kb-steps" aria-label="Progress">
    @foreach ($steps as $key => $step)
      <li class="kb-step-dot" data-step-dot="{{ $key }}">
        <button type="button" data-goto-step="{{ $key }}" disabled>
          <span class="kb-dot"><span class="kb-dot-n">{{ $loop->iteration }}</span><svg class="kb-dot-ok" viewBox="0 0 24 24" aria-hidden="true"><path d="M5 12.5l4.2 4.2L19 7"/></svg></span>
          <span class="kb-dot-label">{{ $step['label'] }}</span>
        </button>
      </li>
    @endforeach
  </ol>

  {{-- 1. Sport --}}
  <section class="kb-step" data-step="sport" aria-labelledby="kb-h-sport">
    <h2 class="kb-title" id="kb-h-sport">{{ $steps['sport']['title'] }}</h2>
    @if (filled($steps['sport']['intro']))<p class="kb-intro">{{ $steps['sport']['intro'] }}</p>@endif
    <div class="kb-grid kb-grid-sports" role="radiogroup" aria-labelledby="kb-h-sport">
        @foreach ($sports as $sport)
          @php($checked = (int) $o('sport_id', $preSport) === $sport->id)
          <label class="kb-sport {{ $checked ? 'is-selected' : '' }}">
            <input class="kb-card-input" type="radio" name="sport_id" value="{{ $sport->id }}" data-sport-name="{{ $sport->name }}" data-kit-mode="sport" @checked($checked)>
            <span class="kb-tick" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M5 12.5l4.2 4.2L19 7"/></svg></span>
            <span class="kb-sport-img">@if ($sport->image_url)<img src="{{ $sport->image_url }}" alt="" loading="lazy">@endif</span>
            <span class="kb-sport-name">{{ $sport->name }}</span>
          </label>
        @endforeach
        @php($trainingSlugs = ['kit-training-shirts', 'kit-training-t-shirts', 'kit-training-shorts', 'kit-training-pants'])
        @php($isExcludedKit = fn ($opt) => in_array($opt->slug, ['jersey', 'shorts', 'kit-soccer-jersey', 'kit-football-shorts'], true) || in_array(strtolower(trim($opt->name)), ['jersey', 'shorts', 'soccer jersey', 'football shorts'], true))
        @php($stepOneExtra = $allOptions->filter(fn ($opt) => $opt->sports->isEmpty() && ! $isExcludedKit($opt) && ! in_array($opt->slug, $trainingSlugs, true) && ! str_starts_with($opt->slug, 'training-'))->values())
        <label class="kb-sport kb-sport-product">
          <input class="kb-card-input" type="radio" name="sport_id" value="{{ $sports->first()->id }}" data-sport-name="Training Wear" data-kit-mode="training">
          <span class="kb-tick" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M5 12.5l4.2 4.2L19 7"/></svg></span>
          <span class="kb-sport-img"><img src="{{ asset('images/products/training-shirts.jpg') }}" alt="" loading="lazy"></span>
          <span class="kb-sport-name">Training Wear</span>
        </label>
        @foreach ($stepOneExtra as $extraOpt)
          <label class="kb-sport kb-sport-product">
            <input class="kb-card-input" type="radio" name="sport_id" value="{{ $sports->first()->id }}" data-sport-name="{{ $extraOpt->name }}" data-kit-mode="single" data-preselect-kit="{{ $extraOpt->id }}">
            <span class="kb-tick" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M5 12.5l4.2 4.2L19 7"/></svg></span>
            <span class="kb-sport-img">@if ($extraOpt->image_url)<img src="{{ $extraOpt->image_url }}" alt="" loading="lazy">@endif</span>
            <span class="kb-sport-name">{{ $extraOpt->slug === 'socks' ? 'Sports Socks' : $extraOpt->name }}</span>
          </label>
        @endforeach
      </div>
    <p class="kb-error" data-step-error>@if ($e('sport_id')){{ $e('sport_id') }}@endif</p>
  </section>

  {{-- 2. Kit --}}
  <section class="kb-step" data-step="kit" aria-labelledby="kb-h-kit" hidden>
    <h2 class="kb-title" id="kb-h-kit">{{ $steps['kit']['title'] }}</h2>
    @if (filled($steps['kit']['intro']))<p class="kb-intro">{{ $steps['kit']['intro'] }}</p>@endif
    @foreach ($groups->sortBy(fn ($g) => $g->slug === 'your-kit' ? 999 : $g->sort_order) as $group)
      <div class="kb-group" data-kit-group data-group-slug="{{ $group->slug }}">
        <h3 class="kb-group-title">{{ $group->name }}</h3>
        @if (filled($group->description))<p class="kb-group-desc">{{ $group->description }}</p>@endif
        <div class="kb-grid kb-grid-kits">
          @foreach ($group->options->reject($isExcludedKit) as $option)
            @include('partials.kit-builder.kit-card', ['option' => $option->setRelation('group', $group), 'checked' => in_array($option->id, $selectedKits, true), 'name' => 'kits[]'])
          @endforeach
        </div>
      </div>
    @endforeach
    <p class="kb-empty" data-no-kits hidden>No kits are available for this sport yet. Try “{{ $tabs['request']['label'] ?? 'Request Designs' }}” and our designers will help.</p>
    <p class="kb-error" data-step-error>@if ($e('kits')){{ $e('kits') }}@endif</p>
  </section>

  {{-- 3. Logos --}}
  <section class="kb-step" data-step="logos" aria-labelledby="kb-h-logos" hidden>
    <h2 class="kb-title" id="kb-h-logos">{{ $steps['logos']['title'] }}</h2>
    @if (filled($steps['logos']['intro']))<p class="kb-intro">{{ $steps['logos']['intro'] }}</p>@endif
    <div class="kb-box">
      <div class="kb-two">
        <div class="kb-field">
          <span class="kb-label">Club crest</span>
          <label class="kb-drop {{ $e('crest') ? 'kb-invalid' : '' }}">
            <input type="file" name="crest" accept=".jpg,.jpeg,.png,.webp,.svg,.pdf,.ai,.eps" data-file-preview>
            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 16V4m0 0l-4 4m4-4l4 4M4 16v3a1 1 0 001 1h14a1 1 0 001-1v-3"/></svg>
            <span class="kb-drop-t">Upload your crest</span>
            <span class="kb-drop-s">PNG, JPG, SVG, PDF, AI or EPS · up to 10 MB</span>
            <span class="kb-files" data-file-list></span>
          </label>
          @if ($e('crest'))<p class="kb-error">{{ $e('crest') }}</p>@endif
        </div>
        <div class="kb-field">
          <span class="kb-label">Sponsor logos <span class="kb-opt">(up to 8)</span></span>
          <label class="kb-drop {{ $e('sponsors') || $e('sponsors.0') ? 'kb-invalid' : '' }}">
            <input type="file" name="sponsors[]" multiple accept=".jpg,.jpeg,.png,.webp,.svg,.pdf,.ai,.eps" data-file-preview data-max-files="8">
            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 16V4m0 0l-4 4m4-4l4 4M4 16v3a1 1 0 001 1h14a1 1 0 001-1v-3"/></svg>
            <span class="kb-drop-t">Upload sponsor logos</span>
            <span class="kb-drop-s">Select several files at once</span>
            <span class="kb-files" data-file-list></span>
          </label>
          @foreach ($isOld ? $errors->get('sponsors*') : [] as $messages)<p class="kb-error">{{ $messages[0] }}</p>@endforeach
        </div>
      </div>
      @if ($isOld && $errors->any())<p class="kb-hint">For security, files need to be selected again after a form error.</p>@endif

    </div>
  </section>

  {{-- 4. Playing kit --}}
  <section class="kb-step" data-step="playing_kit" aria-labelledby="kb-h-playing" hidden>
    <h2 class="kb-title" id="kb-h-playing">{{ $steps['playing_kit']['title'] }}</h2>
    @if (filled($steps['playing_kit']['intro']))<p class="kb-intro">{{ $steps['playing_kit']['intro'] }}</p>@endif

    <div class="kb-design">
      <div class="kb-preview" aria-hidden="true">
        <svg viewBox="0 0 200 320" data-kit-preview>
          <g data-part="jersey">
          <path data-fill="primary" fill="#1f2a6b" d="M70 20 L40 32 L14 62 L36 84 L52 70 L52 180 L148 180 L148 70 L164 84 L186 62 L160 32 L130 20 C124 34 112 40 100 40 C88 40 76 34 70 20 Z"/>
          <polygon data-fill="sleeve" fill="#1f2a6b" points="40,32 14,62 36,84 52,70 52,46"/>
          <polygon data-fill="sleeve" fill="#1f2a6b" points="160,32 186,62 164,84 148,70 148,46"/>
          <path data-fill="accent" fill="#ffffff" d="M70 20 C76 34 88 40 100 40 C112 40 124 34 130 20 L122 17 C116 28 108 32 100 32 C92 32 84 28 78 17 Z"/>
          <path d="M70 20 L40 32 L14 62 L36 84 L52 70 L52 180 L148 180 L148 70 L164 84 L186 62 L160 32 L130 20 C124 34 112 40 100 40 C88 40 76 34 70 20 Z" fill="none" stroke="#0b1020" stroke-opacity=".35" stroke-width="1.5"/>
          <text data-preview-number x="100" y="120" text-anchor="middle" font-size="40" font-weight="800" font-family="system-ui, sans-serif" fill="#ffffff" stroke="#1f2a6b" stroke-width="7" stroke-linejoin="round" paint-order="stroke" hidden>10</text>
          </g>
          <g data-part="shorts">
          <path data-fill="shorts" fill="#ffffff" stroke="#111" stroke-opacity=".35" stroke-width="1.5" d="M58 190 H142 L150 252 H108 L100 220 L92 252 H50 Z"/>
          </g>
          <g data-part="socks" stroke="#111" stroke-opacity=".35" stroke-width="1.5">
            <path data-fill="primary" fill="#1f2a6b" d="M62 260 H86 V296 L76 310 Q68 318 56 314 Q50 306 58 300 L62 294 Z"/>
            <path data-fill="primary" fill="#1f2a6b" d="M114 260 H138 V294 L142 300 Q150 306 144 314 Q132 318 124 310 L114 296 Z"/>
          </g>
        </svg>
      </div>

      <div class="kb-box kb-design-fields">
        @foreach ($colourFields as $field => $cf)
          @php($val = $o($field, $cf['default']))
          <div class="kb-colour" data-colour-field="{{ $field }}">
            <div class="kb-colour-head">
              <span class="kb-label">{{ $cf['label'] }} @if ($cf['required'])<b>*</b>@else<span class="kb-opt">(optional)</span>@endif</span>
              <span class="kb-colour-val" data-colour-label></span>
            </div>
            <div class="kb-swatches">
              @foreach ($colours as $c)
                <button type="button" class="kb-swatch" style="--sw: {{ $c['hex'] }}" data-hex="{{ strtolower($c['hex']) }}" data-name="{{ $c['name'] }}" title="{{ $c['name'] }}" aria-label="{{ $c['name'] }}" aria-pressed="false"></button>
              @endforeach
              <label class="kb-swatch kb-swatch-custom" title="Custom colour"><span class="sr-only">Custom colour</span><input type="color" data-colour-custom value="{{ $val ?: '#888888' }}"></label>
              @unless ($cf['required'])<button type="button" class="kb-swatch-none" data-colour-clear>None</button>@endunless
            </div>
            <input type="hidden" name="{{ $field }}" value="{{ $val }}" data-colour-input>
            @if ($e($field))<p class="kb-error">{{ $e($field) }}</p>@endif
          </div>
        @endforeach

        <div class="kb-toggles">
          <label class="kb-check"><input type="checkbox" name="player_names" value="1" @checked($o('player_names'))> Add player names</label>
          <label class="kb-check"><input type="checkbox" name="player_numbers" value="1" @checked($o('player_numbers', true)) data-toggle-number> Add shirt numbers</label>
        </div>
      </div>
    </div>

    <div class="kb-box mt-lg">
      <h3 class="kb-sub">How many do you need?</h3>
      <div class="kb-qty" data-qty-table>
        @foreach ($allOptions as $option)
          <div class="kb-qty-row" data-qty-row="{{ $option->id }}" data-min="{{ $option->min_quantity }}" data-name="{{ $option->name }}" hidden>
            <div class="kb-qty-kit">
              @if ($option->image_url)<img src="{{ $option->image_url }}" alt="" loading="lazy">@endif
              <div><b>{{ $option->name }}</b>@if ($option->min_quantity)<small>Minimum {{ $option->min_quantity }}</small>@endif</div>
            </div>
            <label class="kb-qty-in"><span>{{ $kb['kids_label'] ?? 'Kids' }}</span>
              <input type="number" name="qty[{{ $option->id }}][kids]" min="0" max="5000" inputmode="numeric" value="{{ $o("qty.{$option->id}.kids", 0) }}" data-qty="kids"></label>
            <label class="kb-qty-in"><span>{{ $kb['adult_label'] ?? 'Adult' }}</span>
              <input type="number" name="qty[{{ $option->id }}][adult]" min="0" max="5000" inputmode="numeric" value="{{ $o("qty.{$option->id}.adult", 0) }}" data-qty="adult" class="{{ $e("qty.{$option->id}.adult") ? 'kb-invalid' : '' }}"></label>
            @if ($e("qty.{$option->id}.adult"))<p class="kb-error kb-full">{{ $e("qty.{$option->id}.adult") }}</p>@endif
          </div>
        @endforeach
      </div>
    </div>
    <p class="kb-error" data-step-error></p>
  </section>

  {{-- 5. Confirm --}}
  <section class="kb-step" data-step="confirm" aria-labelledby="kb-h-confirm" hidden>
    <h2 class="kb-title" id="kb-h-confirm">{{ $steps['confirm']['title'] }}</h2>
    @if (filled($steps['confirm']['intro']))<p class="kb-intro">{{ $steps['confirm']['intro'] }}</p>@endif
    <div class="kb-confirm">
      <div class="kb-box kb-summary" data-kb-summary aria-live="polite"></div>
      <div class="kb-box">
        <h3 class="kb-sub">Your details</h3>
        @include('partials.kit-builder.contact')
        <div class="kb-fields mt">
          <div class="kb-field">
            <label for="design-required-by">Needed by <span class="kb-opt">(optional)</span></label>
            <input id="design-required-by" type="date" name="required_by" value="{{ $o('required_by') }}" min="{{ now()->addDay()->toDateString() }}" class="{{ $e('required_by') ? 'kb-invalid' : '' }}">
            @if ($e('required_by'))<p class="kb-error">{{ $e('required_by') }}</p>@endif
          </div>
          <div class="kb-field kb-full">
            <label for="design-notes">Anything else? <span class="kb-opt">(optional)</span></label>
            <textarea id="design-notes" name="notes" rows="3" maxlength="3000" placeholder="Design ideas, size breakdown, delivery details…">{{ $o('notes') }}</textarea>
          </div>
        </div>
      </div>
    </div>
  </section>

  <div class="kb-bar">
    <button type="button" class="kb-btn kb-btn-ghost" data-kb-back>Back</button>
    <span class="kb-progress" data-kb-progress aria-live="polite"></span>
    <button type="button" class="kb-btn kb-btn-primary" data-kb-next>
      <span data-next-label>Continue</span>
      <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 12h14m-5-5l5 5-5 5"/></svg>
    </button>
  </div>
</form>
@endif
