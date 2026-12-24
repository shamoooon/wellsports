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
    'primary_colour' => ['label' => 'Main colour', 'required' => true, 'default' => $colours->first()['hex'] ?? '#1f2a6b'],
    'secondary_colour' => ['label' => 'Second colour', 'required' => false, 'default' => '#ffffff'],
    'accent_colour' => ['label' => 'Trim / collar colour', 'required' => false, 'default' => ''],
  ];
  // Server-side errors are mapped back to the step that owns the field.
  $errorStep = null;
  if ($isOld && $errors->any()) {
    $map = ['sport_id' => 'sport', 'kits' => 'kit', 'crest' => 'logos', 'sponsors' => 'logos', 'logo_' => 'logos',
            '_colour' => 'playing_kit', 'pattern' => 'playing_kit', 'qty' => 'playing_kit', 'player_' => 'playing_kit'];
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
            <input class="kb-card-input" type="radio" name="sport_id" value="{{ $sport->id }}" data-sport-name="{{ $sport->name }}" @checked($checked)>
            <span class="kb-tick" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M5 12.5l4.2 4.2L19 7"/></svg></span>
            <span class="kb-sport-img">@if ($sport->image_url)<img src="{{ $sport->image_url }}" alt="" loading="lazy">@endif</span>
            <span class="kb-sport-name">{{ $sport->name }}</span>
          </label>
        @endforeach
      </div>
    <p class="kb-error" data-step-error>@if ($e('sport_id')){{ $e('sport_id') }}@endif</p>
  </section>

  {{-- 2. Kit --}}
  <section class="kb-step" data-step="kit" aria-labelledby="kb-h-kit" hidden>
    <h2 class="kb-title" id="kb-h-kit">{{ $steps['kit']['title'] }}</h2>
    @if (filled($steps['kit']['intro']))<p class="kb-intro">{{ $steps['kit']['intro'] }}</p>@endif
    @foreach ($groups as $group)
      <div class="kb-group" data-kit-group>
        <h3 class="kb-group-title">{{ $group->name }}</h3>
        @if (filled($group->description))<p class="kb-group-desc">{{ $group->description }}</p>@endif
        <div class="kb-grid kb-grid-kits">
          @foreach ($group->options as $option)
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
          <label class="kb-check mt"><input type="checkbox" name="design_crest" value="1" @checked($o('design_crest'))> I don’t have a crest yet — please design one for me</label>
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

      @if (! empty($kb['logo_positions']))
        <div class="kb-field mt-lg">
          <span class="kb-label">Where should your logos go?</span>
          <div class="kb-chips">
            @foreach ($kb['logo_positions'] as $pos)
              <label class="kb-chip"><input type="checkbox" name="logo_positions[]" value="{{ $pos }}" @checked(in_array($pos, (array) $o('logo_positions', []), true))><span>{{ $pos }}</span></label>
            @endforeach
          </div>
        </div>
      @endif
      <div class="kb-field mt-lg">
        <label for="design-logo-notes">Logo notes <span class="kb-opt">(optional)</span></label>
        <textarea id="design-logo-notes" name="logo_notes" rows="2" maxlength="1000" placeholder="e.g. main sponsor across the chest, crest on left chest">{{ $o('logo_notes') }}</textarea>
      </div>
    </div>
  </section>

  {{-- 4. Playing kit --}}
  <section class="kb-step" data-step="playing_kit" aria-labelledby="kb-h-playing" hidden>
    <h2 class="kb-title" id="kb-h-playing">{{ $steps['playing_kit']['title'] }}</h2>
    @if (filled($steps['playing_kit']['intro']))<p class="kb-intro">{{ $steps['playing_kit']['intro'] }}</p>@endif

    <div class="kb-design">
      <div class="kb-preview" aria-hidden="true">
        <svg viewBox="0 0 200 260" data-kit-preview>
          <defs>
            <clipPath id="kb-body-clip"><path d="M70 20 L40 32 L14 62 L36 84 L52 70 L52 180 L148 180 L148 70 L164 84 L186 62 L160 32 L130 20 C124 34 112 40 100 40 C88 40 76 34 70 20 Z"/></clipPath>
            <linearGradient id="kb-grad" x1="0" y1="0" x2="0" y2="1"><stop offset="0" data-grad-a stop-color="#1f2a6b"/><stop offset="1" data-grad-b stop-color="#ffffff"/></linearGradient>
          </defs>
          <path data-fill="primary" fill="#1f2a6b" d="M70 20 L40 32 L14 62 L36 84 L52 70 L52 180 L148 180 L148 70 L164 84 L186 62 L160 32 L130 20 C124 34 112 40 100 40 C88 40 76 34 70 20 Z"/>
          <g clip-path="url(#kb-body-clip)" data-fill-group="secondary" fill="#ffffff">
            <g data-pattern="stripes" hidden><rect x="58" y="0" width="12" height="200"/><rect x="82" y="0" width="12" height="200"/><rect x="106" y="0" width="12" height="200"/><rect x="130" y="0" width="12" height="200"/></g>
            <g data-pattern="pinstripes" hidden><rect x="60" y="0" width="2" height="200"/><rect x="72" y="0" width="2" height="200"/><rect x="84" y="0" width="2" height="200"/><rect x="96" y="0" width="2" height="200"/><rect x="108" y="0" width="2" height="200"/><rect x="120" y="0" width="2" height="200"/><rect x="132" y="0" width="2" height="200"/><rect x="144" y="0" width="2" height="200"/></g>
            <g data-pattern="hoops" hidden><rect x="0" y="56" width="200" height="16"/><rect x="0" y="88" width="200" height="16"/><rect x="0" y="120" width="200" height="16"/><rect x="0" y="152" width="200" height="16"/></g>
            <g data-pattern="sash" hidden><polygon points="40,40 70,40 170,180 140,180"/></g>
            <g data-pattern="halves" hidden><rect x="100" y="0" width="100" height="200"/></g>
            <g data-pattern="chevron" hidden><polygon points="52,60 100,100 148,60 148,82 100,122 52,82"/></g>
            <g data-pattern="gradient" hidden><rect x="0" y="40" width="200" height="140" fill="url(#kb-grad)"/></g>
          </g>
          <polygon data-fill="sleeve" fill="#1f2a6b" points="40,32 14,62 36,84 52,70 52,46"/>
          <polygon data-fill="sleeve" fill="#1f2a6b" points="160,32 186,62 164,84 148,70 148,46"/>
          <path data-fill="accent" fill="#ffffff" d="M70 20 C76 34 88 40 100 40 C112 40 124 34 130 20 L122 17 C116 28 108 32 100 32 C92 32 84 28 78 17 Z"/>
          <path d="M70 20 L40 32 L14 62 L36 84 L52 70 L52 180 L148 180 L148 70 L164 84 L186 62 L160 32 L130 20 C124 34 112 40 100 40 C88 40 76 34 70 20 Z" fill="none" stroke="#0b1020" stroke-opacity=".35" stroke-width="1.5"/>
          <text data-preview-number x="100" y="120" text-anchor="middle" font-size="40" font-weight="800" font-family="system-ui, sans-serif" fill="#ffffff" stroke="#1f2a6b" stroke-width="7" stroke-linejoin="round" paint-order="stroke" hidden>10</text>
          <path data-fill="shorts" fill="#ffffff" stroke="#111" stroke-opacity=".35" stroke-width="1.5" d="M58 190 H142 L150 252 H108 L100 220 L92 252 H50 Z"/>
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

        @if (! empty($kb['patterns']))
          <div class="kb-field">
            <span class="kb-label">Style</span>
            <div class="kb-chips">
              @foreach ($kb['patterns'] as $pattern)
                <label class="kb-chip"><input type="radio" name="pattern" value="{{ $pattern }}" @checked($o('pattern', $kb['patterns'][0]) === $pattern)><span>{{ $pattern }}</span></label>
              @endforeach
            </div>
          </div>
        @endif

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
          <div class="kb-qty-row" data-qty-row="{{ $option->id }}" data-kids-price="{{ $option->kids_price }}" data-adult-price="{{ $option->adult_price }}" data-min="{{ $option->min_quantity }}" data-name="{{ $option->name }}" hidden>
            <div class="kb-qty-kit">
              @if ($option->image_url)<img src="{{ $option->image_url }}" alt="" loading="lazy">@endif
              <div><b>{{ $option->name }}</b>@if ($option->min_quantity)<small>Minimum {{ $option->min_quantity }}</small>@endif</div>
            </div>
            <label class="kb-qty-in"><span>{{ $kb['kids_label'] ?? 'Kids' }}@if ($option->kids_price !== null) <em>{{ \App\Models\KitOption::money($option->kids_price) }}</em>@endif</span>
              <input type="number" name="qty[{{ $option->id }}][kids]" min="0" max="5000" inputmode="numeric" value="{{ $o("qty.{$option->id}.kids", 0) }}" data-qty="kids"></label>
            <label class="kb-qty-in"><span>{{ $kb['adult_label'] ?? 'Adult' }}@if ($option->adult_price !== null) <em>{{ \App\Models\KitOption::money($option->adult_price) }}</em>@endif</span>
              <input type="number" name="qty[{{ $option->id }}][adult]" min="0" max="5000" inputmode="numeric" value="{{ $o("qty.{$option->id}.adult", 0) }}" data-qty="adult" class="{{ $e("qty.{$option->id}.adult") ? 'kb-invalid' : '' }}"></label>
            <div class="kb-qty-total" data-line-total>—</div>
            @if ($e("qty.{$option->id}.adult"))<p class="kb-error kb-full">{{ $e("qty.{$option->id}.adult") }}</p>@endif
          </div>
        @endforeach
        @if ($kb['show_prices'] ?? true)
          <div class="kb-qty-foot"><span>Estimated total <small>(before any club discount, excl. delivery)</small></span><b data-grand-total>—</b></div>
        @endif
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
