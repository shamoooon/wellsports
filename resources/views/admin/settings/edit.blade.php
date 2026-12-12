@extends('admin.layouts.app')
@section('title', 'Settings')

@section('content')
@php($b = config('wellsports.brand'))
<div class="page-head"><div><h1>Settings</h1><p>Website information used across the header, footer, emails and structured data.</p></div></div>
<div class="grid" style="grid-template-columns:220px minmax(0,1fr);align-items:start">
  <nav class="subnav">
    @foreach ($groups as $key => $g)
      <a class="{{ $group === $key ? 'on' : '' }}" href="{{ route('admin.settings.edit', $key) }}"><x-admin.icon :name="$g['icon']" size="sm" /> {{ $g['label'] }}</a>
    @endforeach
  </nav>
  <div style="max-width:860px">
    <form method="POST" action="{{ route('admin.settings.update', $group) }}" enctype="multipart/form-data" class="card">
      @csrf @method('PUT')
      @switch($group)
        @case('general')
          <div class="card-head"><div><h3>General</h3><p>Brand name, taglines and logos.</p></div></div>
          <div class="card-body"><div class="form-grid">
            <div class="field"><label for="name">Website / brand name <span class="req">*</span></label><input class="input" id="name" name="name" value="{{ old('name', $b['name']) }}" required></div>
            <div class="field"><label for="legal_entity">Legal company name <span class="req">*</span></label><input class="input" id="legal_entity" name="legal_entity" value="{{ old('legal_entity', $b['legal_entity']) }}" required></div>
            <div class="field full"><label for="topbar_tagline">Top bar tagline</label><input class="input" id="topbar_tagline" name="topbar_tagline" value="{{ old('topbar_tagline', $b['topbar_tagline']) }}"></div>
            <div class="field full"><label for="footer_tagline">Footer tagline</label><textarea class="textarea" id="footer_tagline" name="footer_tagline" rows="2">{{ old('footer_tagline', $b['footer_tagline']) }}</textarea></div>
            <div class="field full"><label for="copyright">Copyright line</label><input class="input" id="copyright" name="copyright" value="{{ old('copyright', $b['copyright']) }}"></div>
            @include('admin.partials.image-field', ['name' => 'logo', 'label' => 'Logo (header)', 'url' => media_url($b['logo']), 'help' => 'Transparent PNG or SVG for light backgrounds.', 'wide' => true, 'contain' => true])
            @include('admin.partials.image-field', ['name' => 'logo_white', 'label' => 'White logo (footer & admin)', 'url' => media_url($b['logo_white']), 'help' => 'Transparent PNG or SVG for dark backgrounds.', 'wide' => true, 'contain' => true, 'dark' => true])
            <div class="field full" data-file-wrap><label>Favicon</label>
              <div class="img-input"><div class="preview" id="preview-favicon" style="width:64px;height:64px">@if ($b['favicon'])<img src="{{ media_url($b['favicon']) }}" alt="">@else<x-admin.icon name="image" />@endif</div>
              <div><label class="btn btn-secondary btn-sm file-btn"><x-admin.icon name="upload" size="sm" /> Upload<input type="file" name="favicon" accept=".ico,.png,.svg" data-preview="#preview-favicon"></label><div class="help" data-file-name>ICO, PNG or SVG, up to 512 KB.</div>@error('favicon')<div class="error">{{ $message }}</div>@enderror</div></div>
            </div>
          </div></div>
          @break
        @case('contact')
          <div class="card-head"><div><h3>Contact details</h3><p>Shown in the top bar, footer, enquiry section and WhatsApp button.</p></div></div>
          <div class="card-body"><div class="form-grid">
            <div class="field"><label for="phone">Phone <span class="req">*</span></label><input class="input @error('phone') is-invalid @enderror" id="phone" name="phone" value="{{ old('phone', $b['phone']) }}" required placeholder="+44 7888 631022"><div class="help">Include the country code for a working click-to-call link.</div></div>
            <div class="field"><label for="whatsapp">WhatsApp number</label><input class="input" id="whatsapp" name="whatsapp" value="{{ old('whatsapp', $b['whatsapp'] ?? '') }}" placeholder="Same as phone"><div class="help">International format. Leave blank to use the phone number.</div></div>
            <div class="field"><label for="email">Email <span class="req">*</span></label><input class="input @error('email') is-invalid @enderror" id="email" type="email" name="email" value="{{ old('email', $b['email']) }}" required></div>
            <div class="field"><label for="website">Website URL</label><input class="input @error('website') is-invalid @enderror" id="website" type="url" name="website" value="{{ old('website', $b['website_url']) }}"></div>
            <div class="field"><label for="address_line_1">Address line 1</label><input class="input" id="address_line_1" name="address_line_1" value="{{ old('address_line_1', $b['address_lines'][0] ?? '') }}"></div>
            <div class="field"><label for="address_line_2">Address line 2</label><input class="input" id="address_line_2" name="address_line_2" value="{{ old('address_line_2', $b['address_lines'][1] ?? '') }}"></div>
          </div></div>
          @break
        @case('social')
          <div class="card-head"><div><h3>Social links</h3><p>Filled-in profiles appear in the footer and the homepage Organization schema.</p></div></div>
          <div class="card-body"><div class="form-grid">
            @foreach (['facebook' => 'Facebook', 'instagram' => 'Instagram', 'x' => 'X (Twitter)', 'linkedin' => 'LinkedIn', 'youtube' => 'YouTube', 'tiktok' => 'TikTok'] as $k => $label)
              <div class="field"><label for="{{ $k }}">{{ $label }}</label><input class="input @error($k) is-invalid @enderror" id="{{ $k }}" type="url" name="{{ $k }}" value="{{ old($k, config('wellsports.social.'.$k)) }}" placeholder="https://">@error($k)<div class="error">{{ $message }}</div>@enderror</div>
            @endforeach
          </div></div>
          @break
        @case('email')
          <div class="card-head"><div><h3>Inquiry notifications</h3></div></div>
          <div class="card-body">
            @include('admin.partials.status-toggle', ['name' => 'notify_on_inquiry', 'label' => 'Email me when a new inquiry arrives', 'checked' => config('wellsports.notifications.notify_on_inquiry')])
            <div class="field mt-2"><label for="notify_email">Notification address</label><input class="input" id="notify_email" type="email" name="notify_email" value="{{ old('notify_email', config('wellsports.notifications.notify_email')) }}"></div>
          </div>
          <div class="card-head" style="border-top:1px solid var(--line)"><div><h3>Outgoing email</h3><p>Used for inquiry replies and notifications.</p></div></div>
          <div class="card-body"><div class="form-grid">
            <div class="field"><label for="from_name">From name <span class="req">*</span></label><input class="input" id="from_name" name="from_name" value="{{ old('from_name', $mail['from_name']) }}" required></div>
            <div class="field"><label for="from_address">From address <span class="req">*</span></label><input class="input" id="from_address" type="email" name="from_address" value="{{ old('from_address', $mail['from_address']) }}" required></div>
            <div class="field"><label for="mailer">Delivery method</label>
              <select class="select" id="mailer" name="mailer">
                <option value="smtp" @selected(old('mailer', $mail['mailer']) === 'smtp')>SMTP server</option>
                <option value="sendmail" @selected(old('mailer', $mail['mailer']) === 'sendmail')>Server sendmail</option>
                <option value="log" @selected(! in_array(old('mailer', $mail['mailer']), ['smtp', 'sendmail']))>Log only (testing — no email delivered)</option>
              </select></div>
            <div class="field"></div>
            <div class="field" data-show-when="mailer=smtp"><label for="host">SMTP host</label><input class="input @error('host') is-invalid @enderror" id="host" name="host" value="{{ old('host', $mail['host']) }}" placeholder="smtp.example.com">@error('host')<div class="error">{{ $message }}</div>@enderror</div>
            <div class="field" data-show-when="mailer=smtp"><label for="port">Port</label><input class="input" id="port" type="number" name="port" value="{{ old('port', $mail['port']) }}"></div>
            <div class="field" data-show-when="mailer=smtp"><label for="username">Username</label><input class="input" id="username" name="username" value="{{ old('username', $mail['username']) }}" autocomplete="off"></div>
            <div class="field" data-show-when="mailer=smtp"><label for="password">Password</label><input class="input" id="password" type="password" name="password" autocomplete="new-password" placeholder="{{ $mail['has_password'] ? '•••••••• (saved, encrypted)' : '' }}">
              @if ($mail['has_password'])<label class="check mt-1"><input type="checkbox" name="clear_password" value="1"> Remove saved password</label>@endif</div>
            <div class="field" data-show-when="mailer=smtp"><label for="encryption">Encryption</label><select class="select" id="encryption" name="encryption">@foreach (['tls' => 'TLS (port 587)', 'ssl' => 'SSL (port 465)', 'none' => 'None'] as $k => $l)<option value="{{ $k }}" @selected(old('encryption', $mail['encryption']) === $k)>{{ $l }}</option>@endforeach</select></div>
          </div></div>
          @break
        @case('catalogue')
          <div class="card-head"><div><h3>Catalogue</h3><p>How prices and product listings appear on the website.</p></div></div>
          <div class="card-body">
            @include('admin.partials.status-toggle', ['name' => 'show_prices', 'label' => 'Show prices on the website', 'help' => 'Off hides prices and volume tiers — customers request a quote instead.', 'checked' => config('wellsports.catalogue.show_prices')])
            <div class="form-grid mt-2">
              <div class="field"><label for="currency">Currency symbol</label><input class="input" id="currency" name="currency" value="{{ old('currency', config('wellsports.catalogue.currency')) }}" required maxlength="5"></div>
              <div class="field"><label for="currency_code">Currency code (ISO)</label><input class="input" id="currency_code" name="currency_code" value="{{ old('currency_code', config('wellsports.catalogue.currency_code')) }}" required maxlength="3"></div>
              <div class="field"><label for="products_per_page">Products per page</label><input class="input" id="products_per_page" type="number" min="4" max="60" name="products_per_page" value="{{ old('products_per_page', config('wellsports.catalogue.products_per_page')) }}" required></div>
            </div>
          </div>
          @break
      @endswitch
      <div class="card-foot"><button class="btn btn-primary" type="submit">Save {{ strtolower($groups[$group]['label']) }}</button></div>
    </form>

    @if ($group === 'email')
      <form method="POST" action="{{ route('admin.settings.test-email') }}" class="card">
        @csrf
        <div class="card-head"><div><h3>Send a test email</h3><p>Save your settings first, then check delivery.</p></div></div>
        <div class="card-body flex"><input class="input" type="email" name="to" value="{{ auth()->user()->email }}" required aria-label="Send test to"><button class="btn btn-secondary" type="submit"><x-admin.icon name="send" size="sm" /> Send test</button></div>
      </form>
    @endif
  </div>
</div>
@endsection
