{{-- SEO fields. Expects $model, $base (URL prefix shown in preview), optional $schema (bool) --}}
@php($suffix = config('wellsports.seo.title_suffix'))
<div class="serp mb-3" data-serp data-base="{{ $base }}" data-suffix="{{ $suffix }}">
  <div class="s-url"><i></i><span>{{ parse_url(url('/'), PHP_URL_HOST) }} › <span class="s-path"></span></span></div>
  <div class="s-title"></div>
  <div class="s-desc"></div>
</div>
<div class="form-grid">
  <div class="field full">
    <label for="meta_title">Meta title <span class="opt">— leave blank to use the name{{ $suffix ? ' + “'.trim($suffix).'”' : '' }}</span></label>
    <input class="input @error('meta_title') is-invalid @enderror" id="meta_title" name="meta_title" value="{{ old('meta_title', $model->meta_title) }}" data-count="60" maxlength="255">
    @error('meta_title')<div class="error">{{ $message }}</div>@enderror
  </div>
  <div class="field full">
    <label for="meta_description">Meta description</label>
    <textarea class="textarea @error('meta_description') is-invalid @enderror" id="meta_description" name="meta_description" rows="3" data-count="160" maxlength="320">{{ old('meta_description', $model->meta_description) }}</textarea>
    @error('meta_description')<div class="error">{{ $message }}</div>@enderror
  </div>
  <div class="field full">
    <label for="canonical_url">Canonical URL <span class="opt">— optional, only if another URL is the original</span></label>
    <input class="input @error('canonical_url') is-invalid @enderror" id="canonical_url" name="canonical_url" type="url" value="{{ old('canonical_url', $model->canonical_url) }}" placeholder="https://">
    @error('canonical_url')<div class="error">{{ $message }}</div>@enderror
  </div>
  <div class="full">
    <input type="hidden" name="is_indexable" value="0">
    <label class="switch">
      <span class="s-text"><b>Allow search engines to index</b><small>Off adds “noindex” and removes the page from the sitemap.</small></span>
      <input type="checkbox" name="is_indexable" value="1" @checked(old('is_indexable', $model->is_indexable ?? true))>
    </label>
  </div>
  @if (!empty($schema))
    <div class="field full">
      <label for="schema_markup">Custom schema markup (JSON-LD) <span class="opt">— optional; replaces the automatic schema</span></label>
      <textarea class="textarea code @error('schema_markup') is-invalid @enderror" id="schema_markup" name="schema_markup" rows="6" placeholder='{"@@context":"https://schema.org","@@type":"Product", ...}'>{{ old('schema_markup', $model->schema_markup) }}</textarea>
      @error('schema_markup')<div class="error">{{ $message }}</div>@enderror
    </div>
  @endif
</div>
