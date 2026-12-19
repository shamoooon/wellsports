{{-- Contact fields shared by every form. Expects $m (mode), $o and $e closures --}}
<div class="kb-fields">
  <div class="kb-field">
    <label for="{{ $m }}-name">Your name <b>*</b></label>
    <input id="{{ $m }}-name" name="name" type="text" value="{{ $o('name') }}" required maxlength="120" autocomplete="name" class="{{ $e('name') ? 'kb-invalid' : '' }}">
    @if ($e('name'))<p class="kb-error">{{ $e('name') }}</p>@endif
  </div>
  <div class="kb-field">
    <label for="{{ $m }}-club">Club / organisation <b>*</b></label>
    <input id="{{ $m }}-club" name="club" type="text" value="{{ $o('club') }}" required maxlength="160" autocomplete="organization" placeholder="e.g. Hillingdon FC" class="{{ $e('club') ? 'kb-invalid' : '' }}">
    @if ($e('club'))<p class="kb-error">{{ $e('club') }}</p>@endif
  </div>
  <div class="kb-field">
    <label for="{{ $m }}-email">Email address <b>*</b></label>
    <input id="{{ $m }}-email" name="email" type="email" value="{{ $o('email') }}" required maxlength="160" autocomplete="email" class="{{ $e('email') ? 'kb-invalid' : '' }}">
    @if ($e('email'))<p class="kb-error">{{ $e('email') }}</p>@endif
  </div>
  <div class="kb-field">
    <label for="{{ $m }}-phone">Phone <span class="kb-opt">(optional)</span></label>
    <input id="{{ $m }}-phone" name="phone" type="tel" value="{{ $o('phone') }}" maxlength="40" autocomplete="tel" class="{{ $e('phone') ? 'kb-invalid' : '' }}">
    @if ($e('phone'))<p class="kb-error">{{ $e('phone') }}</p>@endif
  </div>
  <div class="kb-field kb-full">
    <label class="kb-consent">
      <input type="checkbox" name="consent" value="1" required @checked($o('consent'))>
      <span>I’m happy for {{ config('wellsports.brand.legal_entity') }} to contact me about my request.</span>
    </label>
    @if ($e('consent'))<p class="kb-error">{{ $e('consent') }}</p>@endif
  </div>
</div>
