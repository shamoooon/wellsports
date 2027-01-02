@extends('layouts.app')

@section('content')
  @php($showPrices = config('wellsports.catalogue.show_prices'))
  <div class="phead slim">
    <div class="wrap">
      <nav class="crumbs" aria-label="Breadcrumb">
        <a href="{{ route('home') }}">Home</a><span aria-hidden="true">/</span>
        <a href="{{ route('products.index') }}">Products</a>
        @if ($product->category?->parent)<span aria-hidden="true">/</span><a href="{{ $product->category->parent->url }}">{{ $product->category->parent->name }}</a>@endif
        @if ($product->category)<span aria-hidden="true">/</span><a href="{{ $product->category->url }}">{{ $product->category->name }}</a>@endif
        <span aria-hidden="true">/</span><span aria-current="page">{{ $product->name }}</span>
      </nav>
    </div>
  </div>

  <section class="pdp">
    <div class="wrap">
      <div class="gallery" data-gallery>
        <div class="g-main">
          @if ($product->images->isNotEmpty())
            <img src="{{ $product->images->first()->url }}" alt="{{ $product->images->first()->alt ?: $product->name }}" data-gallery-main>
            @if ($product->images->count() > 1)
              <button type="button" class="g-arrow g-prev" data-gallery-step="-1" aria-label="Previous image"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M15 5l-7 7 7 7"/></svg></button>
              <button type="button" class="g-arrow g-next" data-gallery-step="1" aria-label="Next image"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M9 5l7 7-7 7"/></svg></button>
            @endif
          @elseif ($product->image_url)
            <img src="{{ $product->image_url }}" alt="{{ $product->name }}">
          @else
            <div class="ph" style="position:absolute;inset:0"></div>
          @endif
        </div>
        @if ($product->images->count() > 1)
          <div class="g-thumbs">
            @foreach ($product->images as $image)
              <button type="button" data-src="{{ $image->url }}" data-alt="{{ $image->alt ?: $product->name }}" aria-label="Show image {{ $loop->iteration }}" aria-pressed="{{ $loop->first ? 'true' : 'false' }}">
                <img src="{{ $image->url }}" alt="" loading="lazy">
              </button>
            @endforeach
          </div>
        @endif
      </div>

      <div class="pinfo">
        <div class="pinfo-top">
          <div class="pinfo-code">
            @if ($product->category)<div class="eyebrow nol">{{ $product->category->name }}</div>@endif
            @if ($product->sku)<span>SKU: {{ $product->sku }}</span>@endif
          </div>
          @if ($previous || $next)
            <nav class="pstep" aria-label="More in this category">
              @if ($previous)<a class="prev" href="{{ $previous->url }}" rel="prev" aria-label="Previous product: {{ $previous->name }}"><svg><use href="#arr2"/></svg></a>@else<span class="prev" aria-hidden="true"><svg><use href="#arr2"/></svg></span>@endif
              @if ($next)<a href="{{ $next->url }}" rel="next" aria-label="Next product: {{ $next->name }}"><svg><use href="#arr2"/></svg></a>@else<span aria-hidden="true"><svg><use href="#arr2"/></svg></span>@endif
            </nav>
          @endif
        </div>
        <h1 class="disp">{{ $product->name }}</h1>
        <div class="pprice">
          @if ($showPrices && $product->formattedPrice())
            <span>From {{ $product->formattedPrice() }} <small>unit price, excluding shipping</small></span>
          @else
            <span>Wholesale pricing on quote</span>
          @endif
        </div>
        <div class="badges">
          <span>Made to order</span>
          @if ($product->moq)<span>MOQ {{ $product->moq }} {{ \Illuminate\Support\Str::plural('piece', $product->moq) }}</span>@endif
        </div>
        @if ($product->short_description)<p class="lead">{{ $product->short_description }}</p>@endif

        <div class="buy" data-buy>
          <div class="qty">
            <button type="button" data-qty-step="-1" aria-label="Decrease quantity">−</button>
            <input type="number" min="{{ $product->moq ?: 1 }}" value="{{ $product->moq ?: 1 }}" inputmode="numeric" aria-label="Quantity" data-qty>
            <button type="button" data-qty-step="1" aria-label="Increase quantity">+</button>
          </div>
          <a class="btn" href="#quote" data-qty-quote>Request a quote <svg><use href="#arr"/></svg></a>
          <a class="buy-wa" href="{{ config('wellsports.brand.whatsapp_href') }}" target="_blank" rel="noopener noreferrer" aria-label="WhatsApp us"><svg><use href="#whatsapp"/></svg></a>
        </div>
        <p class="buy-note"><svg viewBox="0 0 16 16" aria-hidden="true"><use href="#tick"/></svg> We reply within 24 hours · Digital mockups before production</p>

        @if ($showPrices && !empty($product->price_tiers))
          <div class="tierbox">
            <h2>Volume pricing</h2>
            <div class="tiergrid">
              @foreach ($product->price_tiers as $i => $tier)
                @php($maxQty = $tier['max_qty'] ?? (isset($product->price_tiers[$i + 1]) ? $product->price_tiers[$i + 1]['min_qty'] - 1 : null))
                <div class="tier" data-min="{{ $tier['min_qty'] }}" data-max="{{ $maxQty }}">
                  <b>{{ $tier['min_qty'] }}{{ $maxQty ? '–'.$maxQty : '+' }}</b>
                  <strong>{{ config('wellsports.catalogue.currency') }}{{ number_format($tier['price'], 2) }}</strong>
                  <small>unit price</small>
                </div>
              @endforeach
              @php($lastMax = collect($product->price_tiers)->last()['max_qty'] ?? null)
              @if ($lastMax)
                <a class="tier" href="#quote" data-qty-quote data-min="{{ $lastMax + 1 }}" data-max="">
                  <b>{{ $lastMax + 1 }}+</b>
                  <strong>Exclusive price</strong>
                  <small>on request</small>
                </a>
              @endif
            </div>
            <p class="tiernote">Prices shown are unit prices and do not include shipping.</p>
          </div>
        @endif

        @if ($product->lead_time || $product->sport)
        <dl class="facts">
          @if ($product->lead_time)
            <div><dt>Lead time</dt><dd>{{ $product->lead_time }}</dd></div>
          @endif
          @if ($product->sport)
            <div><dt>Sport</dt><dd><a href="{{ route('sports.show', $product->sport) }}">{{ $product->sport->name }}</a></dd></div>
          @endif
        </dl>
        @endif

        @foreach ($product->options ?? [] as $option)
          <div class="opt">
            <span class="field-lbl">{{ $option['name'] }}</span>
            <div class="chips">
              @foreach (array_filter(array_map('trim', explode(',', $option['values'] ?? ''))) as $value)
                <span>{{ $value }}</span>
              @endforeach
            </div>
          </div>
        @endforeach
      </div>
    </div>
  </section>

  @if ($product->description || !empty($product->specifications))
    <section class="pdetail">
      <div class="wrap">
        @if ($product->description)
          <div class="prose">
            <div class="eyebrow">Overview</div>
            {!! render_markdown($product->description) !!}
          </div>
        @endif
        @if (!empty($product->specifications))
          <div>
            <div class="eyebrow">Specifications</div>
            <table class="specs">
              @foreach ($product->specifications as $spec)
                <tr><th>{{ $spec['label'] }}</th><td>{{ $spec['value'] }}</td></tr>
              @endforeach
            </table>
          </div>
        @endif
      </div>
    </section>
  @endif

  <section class="enq" id="quote">
    <div class="wrap">
      <div class="rv">
        <div class="eyebrow nol">Request for quotation</div>
        <h2 class="disp">Quote for<br>{{ $product->name }}</h2>
        <p style="color:var(--ink-2)">Share your quantities, sizes and colours. We reply within 24 hours.</p>
        <div class="ship-timelines">
          <p><strong>Sample Delivery Timeline:</strong> Your custom sample will be carefully prepared and delivered within <span class="ship-days">12–15 days</span>.</p>
          <p><strong>Bulk Shipment Timeline:</strong> Your order will be securely packed and shipped for delivery within <span class="ship-days">21–25 days</span>.</p>
        </div>
        <div class="enq-guide">
          <strong>What to share in your brief</strong>
          <p>Include your preferred kit colours, estimated quantities, and any club crest or sponsor artwork you already have. Once we receive your details, our team prepares a digital mockup for your review so you can check sizing, placement, and finishes before anything moves to sampling or production.</p>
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

      <form class="rv" action="{{ route('products.quote', $product) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @if (session('quote_submitted'))
          <div class="full alert-box alert-success" role="status">{{ session('quote_submitted') }}</div>
        @endif
        @if ($errors->any())
          <div class="full alert-box alert-error" role="alert">Please check the highlighted fields below and try again.</div>
        @endif

        <div>
          <label for="q-name">Your name <b>*</b></label>
          <input id="q-name" name="name" type="text" value="{{ old('name') }}" required placeholder="Enter your name" class="@error('name') is-invalid @enderror">
          @error('name')<span class="field-error">{{ $message }}</span>@enderror
        </div>
        <div>
          <label for="q-email">Email address <b>*</b></label>
          <input id="q-email" name="email" type="email" value="{{ old('email') }}" required placeholder="Enter your email address" class="@error('email') is-invalid @enderror">
          @error('email')<span class="field-error">{{ $message }}</span>@enderror
        </div>
        <div>
          <label for="q-company">Club / organisation <b>*</b></label>
          <input id="q-company" name="company" type="text" value="{{ old('company') }}" required placeholder="e.g. Hillingdon FC" class="@error('company') is-invalid @enderror">
          @error('company')<span class="field-error">{{ $message }}</span>@enderror
        </div>
        <div>
          <label for="q-phone">Phone</label>
          <input id="q-phone" name="phone" type="tel" value="{{ old('phone') }}" placeholder="Optional phone number" class="@error('phone') is-invalid @enderror">
          @error('phone')<span class="field-error">{{ $message }}</span>@enderror
        </div>
        <div class="full">
          <label for="q-quantity">Quantity <b>*</b></label>
          <input id="q-quantity" name="quantity" type="text" value="{{ old('quantity') }}" required placeholder="{{ $product->moq ? 'Minimum '.$product->moq : 'e.g. 20, 50, 100' }}" class="@error('quantity') is-invalid @enderror">
          @error('quantity')<span class="field-error">{{ $message }}</span>@enderror
        </div>
        <div class="full">
          <span class="field-lbl">Order type &amp; shipping charges</span>
          <div class="ship-grid @error('shipping_option') is-invalid @enderror" role="radiogroup" aria-label="Order type and shipping charges">
            @foreach (config('wellsports.shipping_options') as $key => $option)
              @php($isSelected = old('shipping_option') === $key)
              <label class="ship-card {{ $isSelected ? 'is-selected' : '' }}" for="q-ship-{{ $key }}">
                <div class="ship-main">
                  <input
                    id="q-ship-{{ $key }}"
                    name="shipping_option"
                    type="radio"
                    value="{{ $key }}"
                    {{ $isSelected ? 'checked' : '' }}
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
          <label for="q-details">Requirements <b>*</b></label>
          <textarea id="q-details" name="details" required placeholder="Sizes, colours, branding, delivery date…" class="@error('details') is-invalid @enderror">{{ old('details') }}</textarea>
          @error('details')<span class="field-error">{{ $message }}</span>@enderror
        </div>
        <div class="full">
          <label for="q-artwork">Attach artwork (optional)</label>
          <input id="q-artwork" name="artwork" type="file" accept=".jpg,.jpeg,.png,.pdf,.ai,.eps,.svg,.webp" class="@error('artwork') is-invalid @enderror">
          <p class="hint">Max size 20 MB. Artwork in AI, EPS, PDF or PSD works best. We also take PNG, JPG and WEBP images, an XLSX roster, or a ZIP of everything. Share links work for anything bigger.</p>
          @error('artwork')<span class="field-error">{{ $message }}</span>@enderror
        </div>
        <div class="full">
          <div class="frow">
            <label class="consent" for="q-consent">
              <input id="q-consent" name="consent" type="checkbox" value="1" {{ old('consent') ? 'checked' : '' }} required>
              I’m happy for {{ config('wellsports.brand.legal_entity') }} to contact me about my request.
            </label>
            <button class="btn" type="submit">Send request <svg><use href="#arr"/></svg></button>
          </div>
          @error('consent')<span class="field-error">{{ $message }}</span>@enderror
        </div>
      </form>
    </div>
  </section>

  @if ($related->isNotEmpty())
    <section class="uni">
      <div class="wrap">
        <div class="sec-head rv sec-head-action">
          <div>
            <div class="eyebrow">More from the range</div>
            <h2 class="disp">You may also need</h2>
          </div>
          <a class="btn sm" href="{{ route('products.index') }}">All products <svg><use href="#arr"/></svg></a>
        </div>
        <div class="cats">
          @foreach ($related as $item)
            @include('partials.product-card', ['product' => $item])
          @endforeach
        </div>
      </div>
    </section>
  @endif
@endsection
