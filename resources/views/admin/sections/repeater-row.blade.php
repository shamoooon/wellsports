<div class="r-row" data-row>
  <div class="r-head">
    <b>Item <span data-row-number>{{ is_int($i) ? str_pad($i + 1, 2, '0', STR_PAD_LEFT) : '' }}</span></b>
    @empty($field['fixed'])<button class="btn btn-ghost btn-icon btn-sm" type="button" data-repeater-remove aria-label="Remove item"><x-admin.icon name="trash" size="sm" /></button>@endempty
  </div>
  <div class="r-fields">
    @foreach ($field['fields'] as $sub)
      @php($n = $name.'['.$i.']['.$sub['name'].']')
      @php($v = $row[$sub['name']] ?? null)
      @if ($sub['type'] === 'image')
        <div class="field full" data-row-image>
          <label>{{ $sub['label'] }}</label>
          <div class="img-input">
            <div class="preview">@if ($v)<img src="{{ media_url($v) }}" alt="">@else<x-admin.icon name="image" />@endif</div>
            <div>
              <input type="hidden" name="{{ $n }}" value="{{ $v }}">
              <label class="btn btn-secondary btn-xs file-btn">{{ $v ? 'Replace' : 'Upload' }}<input type="file" name="{{ $name }}[{{ $i }}][{{ $sub['name'] }}_file]" accept="image/*" data-row-preview></label>
              @if ($v)<label class="check mt-1"><input type="checkbox" name="{{ $name }}[{{ $i }}][{{ $sub['name'] }}_remove]" value="1"> Remove</label>@endif
            </div>
          </div>
        </div>
      @elseif ($sub['type'] === 'select')
        <div class="field"><label>{{ $sub['label'] }}</label>
          <select class="select" name="{{ $n }}">@foreach ($sub['options'] as $ok => $ol)<option value="{{ $ok }}" @selected($v === $ok)>{{ $ol }}</option>@endforeach</select></div>
      @elseif ($sub['type'] === 'lines')
        <div class="field full"><label>{{ $sub['label'] }}</label><textarea class="textarea" rows="3" name="{{ $n }}">{{ is_array($v) ? implode("\n", $v) : $v }}</textarea></div>
      @elseif ($sub['type'] === 'textarea')
        <div class="field full"><label>{{ $sub['label'] }}</label><textarea class="textarea" rows="2" name="{{ $n }}">{{ $v }}</textarea></div>
      @else
        <div class="field"><label>{{ $sub['label'] }}</label><input class="input" name="{{ $n }}" value="{{ $v }}"></div>
      @endif
    @endforeach
  </div>
</div>
