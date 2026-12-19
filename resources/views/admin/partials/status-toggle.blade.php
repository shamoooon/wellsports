<input type="hidden" name="{{ $name }}" value="0">
<label class="switch">
  <span class="s-text"><b>{{ $label }}</b>@isset($help)<small>{{ $help }}</small>@endisset</span>
  <input type="checkbox" name="{{ $name }}" value="1" @checked($checked)>
</label>
