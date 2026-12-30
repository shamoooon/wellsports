<!-- ENQUIRY -->
<section class="enq" id="enquiry">
  <div class="wrap">
    @php($head = config('wellsports.sections.enquiry'))
    <div class="rv">
      <div class="eyebrow nol">{{ $head['eyebrow'] }}</div>
      <h2 class="disp">{!! nl2br(e($head['title']), false) !!}</h2>
      <p style="color:var(--ink-2)">{{ $head['intro'] }}</p>
      <div class="ship-timelines">
        <p><strong>Sample Delivery Timeline:</strong> Your custom sample will be carefully prepared and delivered within <span class="ship-days">12–15 days</span>.</p>
        <p><strong>Bulk Shipment Timeline:</strong> Your order will be securely packed and shipped for delivery within <span class="ship-days">21–25 days</span>.</p>
      </div>
      <div class="enq-guide">
        <strong>What to share in your brief</strong>
        <p>Include your sport, preferred kit colours, estimated quantities, and any club crest or sponsor artwork you already have. Once we receive your details, our team prepares a digital mockup for your review so you can check sizing, placement, and finishes before anything moves to sampling or production.</p>
      </div>
      <div class="enq-contacts">
        <a class="tel" href="{{ config('wellsports.brand.phone_href') }}">
          <svg viewBox="0 0 24 24"><path d="M6.6 10.8a15 15 0 006.6 6.6l2.2-2.2a1 1 0 011-.25 11 11 0 003.5.56 1 1 0 011 1V20a1 1 0 01-1 1A17 17 0 013 4a1 1 0 011-1h3.5a1 1 0 011 1 11 11 0 00.56 3.5 1 1 0 01-.25 1z"/></svg>
          {{ config('wellsports.brand.phone') }}
        </a>
        <a class="tel enq-email" href="mailto:{{ config('wellsports.brand.business_email') }}">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="5" width="18" height="14" rx="1"/><path d="M3 7l9 6 9-6"/></svg>
          {{ config('wellsports.brand.business_email') }}
        </a>
      </div>
    </div>

    <form class="rv" action="{{ route('enquiry.store') }}" method="POST" enctype="multipart/form-data">
      @csrf

      @if (session('enquiry_submitted'))
        <div class="full alert-box alert-success" role="status">
          {{ session('enquiry_submitted') }}
        </div>
      @endif

      @if ($errors->any())
        <div class="full alert-box alert-error" role="alert">
          Please check the highlighted fields below and try again.
        </div>
      @endif

      <div>
        <label for="enq-name">Your name <b>*</b></label>
        <input id="enq-name" name="name" type="text" value="{{ old('name') }}" required placeholder="Enter your name" class="@error('name') is-invalid @enderror">
        @error('name')<span class="field-error">{{ $message }}</span>@enderror
      </div>

      <div>
        <label for="enq-email">Email address <b>*</b></label>
        <input id="enq-email" name="email" type="email" value="{{ old('email') }}" required placeholder="Enter your email address" class="@error('email') is-invalid @enderror">
        @error('email')<span class="field-error">{{ $message }}</span>@enderror
      </div>

      <div>
        <label for="enq-club">Club / organisation <b>*</b></label>
        <input id="enq-club" name="club" type="text" value="{{ old('club') }}" required placeholder="e.g. Hillingdon FC" class="@error('club') is-invalid @enderror">
        @error('club')<span class="field-error">{{ $message }}</span>@enderror
      </div>

      <div>
        <label for="enq-sport">Sport / product <b>*</b></label>
        <select id="enq-sport" name="sport" required class="@error('sport') is-invalid @enderror">
          <option value="" disabled {{ old('sport') ? '' : 'selected' }}>Select a sport / product</option>
          @foreach (config('wellsports.enquiry_sports') as $sportOption)
            <option value="{{ $sportOption }}" {{ old('sport') === $sportOption ? 'selected' : '' }}>{{ $sportOption }}</option>
          @endforeach
        </select>
        @error('sport')<span class="field-error">{{ $message }}</span>@enderror
      </div>

      <div class="full">
        <label for="enq-quantity">Quantity <b>*</b></label>
        <input id="enq-quantity" name="quantity" type="text" value="{{ old('quantity') }}" required placeholder="e.g. 20, 50, 100" class="@error('quantity') is-invalid @enderror">
        @error('quantity')<span class="field-error">{{ $message }}</span>@enderror
      </div>

      <div class="full">
        <span class="field-lbl">Order type &amp; shipping charges <b>*</b></span>
        <div class="ship-grid @error('shipping_option') is-invalid @enderror" role="radiogroup" aria-label="Order type and shipping charges">
          @foreach (config('wellsports.shipping_options') as $key => $option)
            @php($isSelected = old('shipping_option') === $key)
            <label class="ship-card {{ $isSelected ? 'is-selected' : '' }}" for="ship-{{ $key }}">
              <div class="ship-main">
                <input
                  id="ship-{{ $key }}"
                  name="shipping_option"
                  type="radio"
                  value="{{ $key }}"
                  {{ $isSelected ? 'checked' : '' }}
                  required
                  data-label="{{ $option['label'] }}"
                  data-sale="{{ $option['currency'] }}{{ $option['sale_price'] }}"
                  data-regular="{{ $option['currency'] }}{{ $option['regular_price'] }}"
                >
                <div>
                  <span class="ship-title">{{ $option['label'] }}</span>
                  <span class="ship-desc">{{ $option['description'] }}</span>
                </div>
              </div>
              <div class="ship-prices">
                <strong class="ship-price-sale">{{ $option['currency'] }}{{ $option['sale_price'] }}</strong>
                <span class="ship-price-orig" aria-label="Regular shipping price {{ $option['currency'] }}{{ $option['regular_price'] }}">{{ $option['currency'] }}{{ $option['regular_price'] }}</span>
              </div>
            </label>
          @endforeach
        </div>
        <p class="ship-summary" id="ship-summary" aria-live="polite">
          @if (old('shipping_option') && isset(config('wellsports.shipping_options')[old('shipping_option')]))
            @php($selectedShip = config('wellsports.shipping_options')[old('shipping_option')])
            Selected shipping: <strong>{{ $selectedShip['label'] }}</strong> — <strong>{{ $selectedShip['currency'] }}{{ $selectedShip['sale_price'] }}</strong> sale (regular {{ $selectedShip['currency'] }}{{ $selectedShip['regular_price'] }})
          @else
            Select your order type above to apply the sale shipping charge.
          @endif
        </p>
        @error('shipping_option')<span class="field-error">{{ $message }}</span>@enderror
      </div>

      <div class="full">
        <label for="enq-details">Tell us about your kit <b>*</b></label>
        <textarea id="enq-details" name="details" required placeholder="Share your requirements, colours, design ideas or any other details…" class="@error('details') is-invalid @enderror">{{ old('details') }}</textarea>
        @error('details')<span class="field-error">{{ $message }}</span>@enderror
      </div>

      <div class="full">
        <label for="enq-artwork">Attach artwork (optional)</label>
        <input id="enq-artwork" name="artwork[]" type="file" multiple data-max-files="{{ ini_get('max_file_uploads') }}" data-max-bytes="{{ ini_parse_quantity(ini_get('post_max_size')) }}" class="@if ($errors->has('artwork') || $errors->has('artwork.*')) is-invalid @endif">
        <div class="file-list" data-file-list aria-live="polite"></div>
        <p class="hint">Max size 20 MB per file. Artwork in AI, EPS, PDF or PSD works best. We also take PNG, JPG and WEBP images, an XLSX roster, or a ZIP of everything. Share links work for anything bigger.</p>
        @foreach ($errors->get('artwork.*') as $messages)<span class="field-error">{{ $messages[0] }}</span>@endforeach
        @error('artwork')<span class="field-error">{{ $message }}</span>@enderror
      </div>

      <div class="full">
        <div class="frow">
          <label class="consent" for="enq-consent">
            <input id="enq-consent" name="consent" type="checkbox" value="1" {{ old('consent') ? 'checked' : '' }} required>
            I’m happy for {{ config('wellsports.brand.legal_entity') }} to contact me about my enquiry.
          </label>
          <button class="btn" type="submit">Request a sample <svg><use href="#arr"/></svg></button>
        </div>
        @error('consent')<span class="field-error">{{ $message }}</span>@enderror
      </div>
    </form>
  </div>
</section>
