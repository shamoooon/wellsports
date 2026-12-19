{{-- "Club Vote": we create several designs and the club votes on them. --}}
@php
  $m = 'vote';
  $isOld = old('mode') === $m;
  $o = fn ($k, $d = null) => $isOld ? old($k, $d) : $d;
  $e = fn ($k) => $isOld ? $errors->first($k) : null;
  $info = $kb['vote'] ?? [];
@endphp
<form class="kb-panel" id="kb-panel-vote" role="tabpanel" aria-labelledby="kb-tab-vote" data-kb-panel="vote" data-kb-simple
  action="{{ route('kit-builder.store') }}" method="POST" @if ($mode !== 'vote') hidden @endif>
  @csrf
  <input type="hidden" name="mode" value="vote">
  <h2 class="kb-title">{{ $info['title'] ?? 'Club Vote' }}</h2>
  @if (filled($info['intro'] ?? null))<p class="kb-intro">{{ $info['intro'] }}</p>@endif

  <ol class="kb-how">
    <li><span>1</span><b>Tell us about your club</b><small>Sport, colours and how many designs you want.</small></li>
    <li><span>2</span><b>We design the options</b><small>Our designers create your shortlist for free.</small></li>
    <li><span>3</span><b>Your club votes</b><small>Share a private link with players and parents.</small></li>
    <li><span>4</span><b>The winner is made</b><small>We confirm sizes and start production.</small></li>
  </ol>

  <div class="kb-box kb-narrow">
    <h3 class="kb-sub">Your vote</h3>
    <div class="kb-fields">
      <div class="kb-field">
        <label for="vote-sport">Sport <b>*</b></label>
        <select id="vote-sport" name="sport_id" required class="{{ $e('sport_id') ? 'kb-invalid' : '' }}">
          <option value="">Select your sport</option>
          @foreach ($sports as $sport)<option value="{{ $sport->id }}" @selected((int) $o('sport_id', $preSport) === $sport->id)>{{ $sport->name }}</option>@endforeach
        </select>
        @if ($e('sport_id'))<p class="kb-error">{{ $e('sport_id') }}</p>@endif
      </div>
      <div class="kb-field">
        <label for="vote-count">Designs to vote on <b>*</b></label>
        <select id="vote-count" name="design_count" required class="{{ $e('design_count') ? 'kb-invalid' : '' }}">
          @foreach (range(2, 6) as $n)<option value="{{ $n }}" @selected((int) $o('design_count', 3) === $n)>{{ $n }} designs</option>@endforeach
        </select>
        @if ($e('design_count'))<p class="kb-error">{{ $e('design_count') }}</p>@endif
      </div>
      <div class="kb-field">
        <label for="vote-voters">Roughly how many voters? <span class="kb-opt">(optional)</span></label>
        <input id="vote-voters" type="number" name="voters" min="1" max="100000" value="{{ $o('voters') }}" class="{{ $e('voters') ? 'kb-invalid' : '' }}">
        @if ($e('voters'))<p class="kb-error">{{ $e('voters') }}</p>@endif
      </div>
      <div class="kb-field">
        <label for="vote-deadline">Voting closes on <b>*</b></label>
        <input id="vote-deadline" type="date" name="vote_deadline" required value="{{ $o('vote_deadline') }}" min="{{ now()->addDay()->toDateString() }}" class="{{ $e('vote_deadline') ? 'kb-invalid' : '' }}">
        @if ($e('vote_deadline'))<p class="kb-error">{{ $e('vote_deadline') }}</p>@endif
      </div>
      <div class="kb-field kb-full">
        <label for="vote-details">Colours, ideas or must-haves <span class="kb-opt">(optional)</span></label>
        <textarea id="vote-details" name="details" rows="3" maxlength="3000">{{ $o('details') }}</textarea>
      </div>
    </div>
  </div>

  <div class="kb-box kb-narrow mt-lg">
    <h3 class="kb-sub">Your details</h3>
    @include('partials.kit-builder.contact')
  </div>

  <div class="kb-bar kb-bar-single">
    <button type="submit" class="kb-btn kb-btn-primary"><span>Start my club vote</span><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 12h14m-5-5l5 5-5 5"/></svg></button>
  </div>
</form>
