{{-- Single image upload with preview. Expects $name, $label, $url (current), optional $help, $removable, $wide, $contain (no crop), $dark (dark backdrop) --}}
<div class="field full" data-file-wrap>
  <label>{{ $label }}</label>
  <div class="img-input">
    <div class="preview {{ $wide ?? false ? 'wide' : '' }} {{ $contain ?? false ? 'contain' : '' }} {{ $dark ?? false ? 'dark' : '' }}" id="preview-{{ $name }}">
      @if ($url)<img src="{{ $url }}" alt="">@else<x-admin.icon name="image" size="lg" />@endif
    </div>
    <div>
      <label class="btn btn-secondary btn-sm file-btn"><x-admin.icon name="upload" size="sm" /> {{ $url ? 'Replace image' : 'Upload image' }}
        <input type="file" name="{{ $name }}" accept="image/*" data-preview="#preview-{{ $name }}">
      </label>
      <div class="help" data-file-name>{{ $help ?? 'JPG, PNG, WebP or SVG, up to 5 MB.' }}</div>
      @if (($removable ?? false) && $url)
        <label class="check mt-1"><input type="checkbox" name="remove_{{ $name }}" value="1"> Remove current image</label>
      @endif
      @error($name)<div class="error">{{ $message }}</div>@enderror
    </div>
  </div>
</div>
