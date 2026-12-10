@extends('admin.layouts.app')
@section('title', 'SEO')

@section('content')
<div class="page-head">
  <div><h1>SEO management</h1><p>Meta tags, URLs, canonical links, indexing and structured data for the whole website.</p></div>
  <div class="actions">
    <a class="btn btn-secondary" href="{{ route('sitemap') }}" target="_blank" rel="noopener"><x-admin.icon name="external" size="sm" /> sitemap.xml</a>
    <a class="btn btn-secondary" href="{{ route('robots') }}" target="_blank" rel="noopener"><x-admin.icon name="external" size="sm" /> robots.txt</a>
  </div>
</div>

<div data-tabs-scope>
<div class="tabs-bar" data-tabs>
  <button type="button" data-tab="pages">Page metadata</button>
  <button type="button" data-tab="global">Global settings</button>
  <a href="{{ route('admin.redirects.index') }}">Redirects <span class="badge plain tone-gray">{{ $redirectCount }}</span></a>
</div>

<div data-tab-panel="pages">
  <div class="grid g-4 mb-3">
    @foreach ($health as $key => $h)
      <a class="stat" href="{{ route('admin.seo.index', ['type' => $key, 'filter' => 'missing']) }}#pages">
        <div class="s-top"><span class="s-label">{{ \Illuminate\Support\Str::plural($h['label']) }}</span><span class="badge {{ $h['missing'] ? 'tone-amber' : 'tone-green' }}">{{ $h['missing'] ? $h['missing'].' to fix' : 'All set' }}</span></div>
        <div class="s-val">{{ $h['total'] - $h['missing'] }}<span class="muted" style="font-size:16px;font-weight:500"> / {{ $h['total'] }}</span></div>
        <div class="s-sub">with custom title &amp; description @if ($h['noindex'])· {{ $h['noindex'] }} noindex @endif</div>
      </a>
    @endforeach
    <a class="stat" href="{{ route('admin.media.index', ['filter' => 'missing_alt']) }}">
      <div class="s-top"><span class="s-label">Image alt text</span><span class="badge {{ $imagesMissingAlt ? 'tone-amber' : 'tone-green' }}">{{ $imagesMissingAlt ? $imagesMissingAlt.' missing' : 'All set' }}</span></div>
      <div class="s-val">{{ $imagesMissingAlt }}</div><div class="s-sub">images without alt text</div>
    </a>
  </div>

  <div class="card">
    <form class="toolbar" method="GET">
      <div class="seg">
        @foreach (\App\Http\Controllers\Admin\SeoController::TYPES as $k => $t)
          <a class="{{ $type === $k ? 'on' : '' }}" href="{{ route('admin.seo.index', ['type' => $k]) }}">{{ \Illuminate\Support\Str::plural($t['label']) }}</a>
        @endforeach
      </div>
      <input type="hidden" name="type" value="{{ $type }}">
      <div class="search"><x-admin.icon name="search" size="sm" /><input class="input" type="search" name="q" value="{{ request('q') }}" placeholder="Search…"></div>
      <select class="select" name="filter" data-autosubmit aria-label="Filter"><option value="">All</option><option value="missing" @selected(request('filter') === 'missing')>Missing title / description</option><option value="noindex" @selected(request('filter') === 'noindex')>Noindex</option></select>
    </form>
    @if ($items->isEmpty())
      @include('admin.partials.empty', ['icon' => 'globe', 'title' => 'Nothing to show', 'text' => 'No items match this filter.'])
    @else
      @foreach ($items as $item)
        @php($path = $item->publicPath($item->slug))
        <details class="list-row" style="display:block">
          <summary class="flex" style="cursor:pointer;list-style:none">
            <div class="grow">
              <b>{{ $item->{$config['name']} }}</b>
              <div class="t-sub mono">{{ $path }}</div>
            </div>
            @foreach ($item->seoMissing() as $miss)<span class="badge tone-amber">No {{ $miss }}</span>@endforeach
            @unless ($item->is_indexable)<span class="badge tone-red">noindex</span>@endunless
            @if ($item->canonical_url)<span class="badge tone-violet">canonical</span>@endif
            <span class="btn btn-secondary btn-sm">Edit SEO</span>
          </summary>
          <form method="POST" action="{{ route('admin.seo.meta', [$type, $item->id]) }}" class="mt-2" style="padding:8px 0 4px">
            @csrf @method('PUT')
            <div class="form-grid">
              <div class="field"><label>URL slug</label><div class="input-group"><span class="addon">{{ \Illuminate\Support\Str::beforeLast($path, '/') }}/</span><input class="input" name="slug" value="{{ $item->slug }}" required></div></div>
              <div class="field"><label>Meta title</label><input class="input" name="meta_title" value="{{ $item->meta_title }}" placeholder="{{ $item->seoTitle() }}" data-count="60"></div>
              <div class="field full"><label>Meta description</label><textarea class="textarea" name="meta_description" rows="2" placeholder="{{ $item->seoDescription() }}" data-count="160">{{ $item->meta_description }}</textarea></div>
              <div class="field"><label>Canonical URL</label><input class="input" type="url" name="canonical_url" value="{{ $item->canonical_url }}" placeholder="{{ url($path) }}"></div>
              <div class="field" style="align-self:end">
                <input type="hidden" name="is_indexable" value="0">
                <label class="check"><input type="checkbox" name="is_indexable" value="1" @checked($item->is_indexable)> Allow indexing</label>
              </div>
            </div>
            <div class="flex mt-2" style="justify-content:flex-end">
              <a class="btn btn-ghost btn-sm" href="{{ route($config['route'], $item) }}">Open full editor</a>
              <button class="btn btn-primary btn-sm" type="submit">Save SEO</button>
            </div>
          </form>
        </details>
      @endforeach
      {{ $items->links() }}
    @endif
  </div>
</div>

<div data-tab-panel="global">
  <form method="POST" action="{{ route('admin.seo.update') }}" enctype="multipart/form-data" style="max-width:900px">
    @csrf @method('PUT')
    <div class="card">
      <div class="card-head"><div><h3>Homepage &amp; defaults</h3><p>Used for the homepage and any page without its own metadata.</p></div></div>
      <div class="card-body">
        <div class="form-grid">
          <div class="field full"><label for="g-title">Homepage meta title <span class="req">*</span></label><input class="input" id="g-title" name="meta_title" value="{{ old('meta_title', config('wellsports.meta.title')) }}" required data-count="60"></div>
          <div class="field full"><label for="g-desc">Homepage meta description <span class="req">*</span></label><textarea class="textarea" id="g-desc" name="meta_description" rows="3" required data-count="160">{{ old('meta_description', config('wellsports.meta.description')) }}</textarea></div>
          <div class="field"><label for="g-suffix">Title suffix</label><input class="input" id="g-suffix" name="title_suffix" value="{{ old('title_suffix', config('wellsports.seo.title_suffix')) }}"><div class="help">Added after page titles, e.g. “ | Well Sports”.</div></div>
          @include('admin.partials.image-field', ['name' => 'og_image', 'label' => 'Default social share image', 'url' => media_url(config('wellsports.seo.og_image')), 'help' => '1200×630 recommended.'])
        </div>
      </div>
    </div>
    <div class="card">
      <div class="card-head"><h3>Indexing &amp; structured data</h3></div>
      <div class="card-body">
        @include('admin.partials.status-toggle', ['name' => 'allow_indexing', 'label' => 'Allow search engines to index the website', 'help' => 'Turn off on staging sites. Adds noindex everywhere and blocks all crawling in robots.txt.', 'checked' => config('wellsports.seo.allow_indexing')])
        @include('admin.partials.status-toggle', ['name' => 'organization_schema', 'label' => 'Organization schema on the homepage', 'help' => 'JSON-LD with name, logo, contact details and social profiles.', 'checked' => config('wellsports.seo.organization_schema')])
        <div class="form-grid mt-2">
          <div class="field"><label for="gv">Google Search Console verification code</label><input class="input" id="gv" name="google_verification" value="{{ old('google_verification', config('wellsports.seo.google_verification')) }}"></div>
          <div class="field"><label for="bv">Bing verification code</label><input class="input" id="bv" name="bing_verification" value="{{ old('bing_verification', config('wellsports.seo.bing_verification')) }}"></div>
          <div class="field full"><label for="robots_extra">Extra robots.txt rules</label><textarea class="textarea code" id="robots_extra" name="robots_extra" rows="4" placeholder="Disallow: /private">{{ old('robots_extra', config('wellsports.seo.robots_extra')) }}</textarea><div class="help">Added under “User-agent: *”. The sitemap link is added automatically.</div></div>
        </div>
      </div>
      <div class="card-foot"><button class="btn btn-primary" type="submit">Save SEO settings</button></div>
    </div>
  </form>
</div>
</div>
@endsection
