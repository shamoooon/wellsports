@extends('layouts.app')

@section('title', 'Contact Us | Let’s Connect — Well Sports')

@section('content')
<style>
/* Contact page additions — inherits the homepage design system and embedded Barlow fonts. */
.contact-hero{position:relative;overflow:hidden;background:#111;color:#fff;padding:92px 0 86px;isolation:isolate}
.contact-hero:before{content:"";position:absolute;inset:0;background:linear-gradient(105deg,rgba(10,10,10,.97) 0%,rgba(10,10,10,.91) 48%,rgba(10,10,10,.55) 100%),radial-gradient(circle at 82% 30%,rgba(117,5,5,.52),transparent 34%);z-index:-1}
.contact-hero:after{content:"";position:absolute;right:-4%;top:-28%;width:48%;height:160%;border:1px solid rgba(255,255,255,.11);transform:rotate(22deg);z-index:-1}
.contact-hero .wrap{position:relative;display:grid;grid-template-columns:1.08fr .92fr;gap:56px;align-items:center}
.contact-hero .eyebrow{color:var(--red-on-dark)}.contact-hero h1{font-size:clamp(52px,7vw,92px);margin:22px 0 20px;max-width:760px}.contact-hero h1 span{color:var(--red-on-dark);display:block}.contact-hero p{color:rgba(255,255,255,.88);font-size:18px;max-width:560px;line-height:1.7}.hero-actions{display:flex;gap:14px;flex-wrap:wrap;margin-top:30px}.btn.btn-outline{background:transparent;border-color:rgba(255,255,255,.5);color:#fff}.btn.btn-outline:hover{background:#fff;color:#111;border-color:#fff}
.hero-art{min-height:310px;position:relative;display:grid;place-items:center}.hero-art .orbit{position:absolute;width:310px;height:310px;border:1px solid rgba(255,255,255,.18);border-radius:50%}.hero-art .orbit:before,.hero-art .orbit:after{content:"";position:absolute;border:1px solid rgba(255,255,255,.13);border-radius:50%;inset:24px}.hero-art .orbit:after{inset:50px}.hero-art .art-card{position:relative;width:min(100%,360px);padding:30px;background:linear-gradient(145deg,#2b2b2b,#171717);border:1px solid rgba(255,255,255,.32);box-shadow:0 30px 80px rgba(0,0,0,.35);transform:rotate(-5deg)}.hero-art .art-label{font:700 13px 'Barlow Condensed',sans-serif;letter-spacing:.2em;text-transform:uppercase;color:var(--red-on-dark)}.hero-art .art-title{font:800 italic clamp(34px,4vw,54px) 'Barlow Condensed',sans-serif;line-height:.92;text-transform:uppercase;margin:18px 0}.hero-art .art-line{height:3px;width:64px;background:var(--red);margin:20px 0}.hero-art .art-foot{font-size:12px;letter-spacing:.14em;text-transform:uppercase;color:rgba(255,255,255,.8)}
.contact-intro{padding:76px 0 34px}.contact-intro .intro-grid{display:grid;grid-template-columns:.8fr 1.2fr;gap:55px;align-items:start}.contact-intro h2{font-size:clamp(34px,4vw,52px);margin:14px 0}.contact-intro p{color:var(--ink-2);font-size:17px;line-height:1.75;margin:0}
.contact-main{padding:38px 0 100px}.contact-layout{display:grid;grid-template-columns:minmax(0,1.35fr) minmax(280px,.65fr);gap:30px;align-items:start}.contact-form-card{background:#fff;border:1px solid var(--line);padding:clamp(24px,4vw,44px);box-shadow:0 18px 55px rgba(0,0,0,.055)}.form-top{display:flex;justify-content:space-between;gap:20px;align-items:flex-start;margin-bottom:30px}.form-top h2{font:800 italic clamp(30px,3vw,42px) 'Barlow Condensed',sans-serif;text-transform:uppercase;line-height:.98;margin:0 0 10px}.form-top p{color:var(--ink-2);margin:0}.required-note{font-size:12px;color:var(--ink-2);white-space:nowrap}.required-note b{color:var(--red)}
.contact-form{display:grid;grid-template-columns:1fr 1fr;gap:20px}.contact-form .field{min-width:0}.contact-form .full{grid-column:1/-1}.contact-form label{margin-bottom:8px}.contact-form input,.contact-form select,.contact-form textarea{width:100%;border:1px solid #dedede;background:#fafafa;padding:14px 15px;font:400 15px 'Barlow',sans-serif;color:var(--ink);outline:none;border-radius:0;transition:.2s}.contact-form input,.contact-form select{min-height:51px}.contact-form textarea{min-height:135px;resize:vertical}.contact-form input:focus,.contact-form select:focus,.contact-form textarea:focus{border-color:var(--red);background:#fff;box-shadow:inset 0 -3px 0 var(--red)}.contact-form input[type=file]{padding:12px;background:#fff}.contact-form .hint{font-size:12px;color:#777;margin-top:6px}.contact-form .consent{display:flex;align-items:flex-start;gap:10px;font:400 13px 'Barlow',sans-serif;letter-spacing:0;text-transform:none;color:var(--ink-2);line-height:1.5}.contact-form .consent input{width:16px;min-height:16px;margin:2px 0 0;accent-color:var(--red);flex:0 0 auto}.contact-form .submit-row{display:flex;align-items:center;gap:18px;flex-wrap:wrap}.contact-form .submit-row small{color:var(--ink-2);font-size:12px}
.contact-aside{display:grid;gap:16px}.aside-card{background:#f6f6f6;padding:26px;border:1px solid #ededed;position:relative;overflow:hidden}.aside-card.featured{background:#171717;color:#fff;border-color:#171717}.aside-card .aside-icon{width:44px;height:44px;display:grid;place-items:center;background:#fff;color:var(--red);margin-bottom:20px}.aside-card.featured .aside-icon{background:var(--red);color:#fff}.aside-card h3{font:700 22px 'Barlow Condensed',sans-serif;text-transform:uppercase;letter-spacing:.04em;margin:0 0 8px}.aside-card p{font-size:14px;line-height:1.65;color:var(--ink-2);margin:0 0 12px}.aside-card.featured p{color:rgba(255,255,255,.65)}.aside-card a{font:700 17px 'Barlow Condensed',sans-serif;color:var(--red);letter-spacing:.03em}.aside-card.featured a{color:#fff}.aside-card .small-label{font:700 11px 'Barlow Condensed',sans-serif;letter-spacing:.16em;text-transform:uppercase;color:var(--red);margin-bottom:8px}.aside-card.featured .small-label{color:var(--red-on-dark)}
.contact-steps{background:#f5f5f5;padding:76px 0}.contact-steps .sec-head{margin-bottom:38px}.contact-steps .steps-grid{display:grid;grid-template-columns:repeat(4,1fr);border-top:1px solid #ddd}.contact-steps .step-card{padding:25px 22px 10px 0;border-right:1px solid #ddd;margin-right:22px}.contact-steps .step-card:last-child{border:0;margin:0}.contact-steps .num{font:800 italic 46px 'Barlow Condensed',sans-serif;color:var(--red);line-height:1}.contact-steps h3{font:700 19px 'Barlow Condensed',sans-serif;text-transform:uppercase;margin:15px 0 8px}.contact-steps p{font-size:14px;color:var(--ink-2);line-height:1.6;margin:0}
.contact-bottom{padding:82px 0;background:#171717;color:#fff;text-align:center}.contact-bottom .eyebrow{justify-content:center;color:var(--red-on-dark)}.contact-bottom .eyebrow:after{display:none}.contact-bottom h2{font-size:clamp(38px,5vw,62px);margin:20px auto 14px;max-width:850px}.contact-bottom p{color:rgba(255,255,255,.68);max-width:620px;margin:0 auto 28px;font-size:17px}
@media(max-width:900px){.contact-hero .wrap{grid-template-columns:1fr;gap:24px}.hero-art{min-height:240px}.hero-art .orbit{width:250px;height:250px}.contact-layout{grid-template-columns:1fr}.contact-aside{grid-template-columns:repeat(2,1fr)}.contact-steps .steps-grid{grid-template-columns:repeat(2,1fr);row-gap:25px}.contact-steps .step-card:nth-child(2){border-right:0;margin-right:0}.contact-intro .intro-grid{grid-template-columns:1fr;gap:18px}}
@media(max-width:600px){.contact-hero{padding:65px 0 58px}.contact-hero h1{font-size:56px}.hero-art{min-height:210px}.hero-art .art-card{max-width:290px;padding:22px}.contact-intro{padding:55px 0 22px}.contact-main{padding:25px 0 65px}.contact-form{grid-template-columns:1fr;gap:16px}.contact-form .full{grid-column:auto}.form-top{display:block}.required-note{margin-top:12px}.contact-aside{grid-template-columns:1fr}.contact-steps{padding:58px 0}.contact-steps .steps-grid{grid-template-columns:1fr}.contact-steps .step-card{border-right:0;border-bottom:1px solid #ddd;margin:0;padding:20px 0}.contact-steps .step-card:last-child{border-bottom:0}.contact-bottom{padding:62px 0}}
</style>

<main class="contact-page">
<section class="contact-hero">
<div class="wrap">
<div class="hero-copy">
<div class="eyebrow">Let’s connect · Start your teamwear project</div>
<h1 class="disp">Your team,<span>Let’s talk</span></h1>
<p>Whether you’re planning a new match kit, refreshing your training wear or ordering for a whole club, we’re here to help you get started.</p>
<div class="hero-actions"><a class="btn" href="#contact-form">Tell us about your team <span aria-hidden="true">→</span></a><a class="btn btn-outline" href="tel:+447888631022">Call our team</a></div>
</div>
<div aria-hidden="true" class="hero-art"><div class="orbit"></div><div class="art-card"><div class="art-label">WELL SPORTS · CUSTOM TEAMWEAR</div><div class="art-title">One team,<br/>One identity</div><div class="art-line"></div><div class="art-foot">Designed in the UK · Made for your team</div></div></div>
</div>
</section>
<section class="contact-intro"><div class="wrap intro-grid"><div><div class="eyebrow">01 / Get in touch</div><h2 class="disp">Good kits start with a conversation</h2></div><p>Tell us a little about your team and what you have in mind. Share your sport, the products you need and an idea of your quantity. We’ll use your brief to understand your project and guide you through the next steps. You can also ask us about samples, artwork and custom teamwear options.</p></div></section>
<section class="contact-main" id="contact-form"><div class="wrap contact-layout">
<div class="contact-form-card">
<div class="form-top"><div><div class="eyebrow">02 / Your enquiry</div><h2>Let’s make your next kit count</h2><p>Complete the form and tell us what your team needs.</p></div><div class="required-note"><b>*</b> Required fields</div></div>
<form class="contact-form rv" action="{{ route('enquiry.store') }}" method="POST" enctype="multipart/form-data">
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
<aside aria-label="Contact information" class="contact-aside">
<div class="aside-card featured"><div class="small-label">Prefer to speak to us?</div><div class="aside-icon"><svg fill="none" height="22" stroke="currentColor" stroke-width="1.8" viewbox="0 0 24 24" width="22"><path d="M5 4h4l2 5-2.5 1.5a15 15 0 0 0 5 5L15 13l5 2v4a2 2 0 0 1-2 2C9 21 3 15 3 6a2 2 0 0 1 2-2Z"></path></svg></div><h3>Give us a call</h3><p>Talk to our team about your requirements and the best way to move forward.</p><a href="tel:+447888631022">+44 7888 631022</a><br><a href="mailto:{{ config('wellsports.brand.business_email') }}">{{ config('wellsports.brand.business_email') }}</a><div class="ship-timelines ship-timelines-dark"><p><strong>Sample Delivery Timeline:</strong> Your custom sample will be carefully prepared and delivered within <span class="ship-days">12–15 days</span>.</p><p><strong>Bulk Shipment Timeline:</strong> Your order will be securely packed and shipped for delivery within <span class="ship-days">21–25 days</span>.</p></div></div>
<div class="aside-card"><div class="small-label">Our UK office</div><div class="aside-icon"><svg fill="none" height="22" stroke="currentColor" stroke-width="1.8" viewbox="0 0 24 24" width="22"><path d="M20 10c0 5-8 12-8 12S4 15 4 10a8 8 0 1 1 16 0Z"></path><circle cx="12" cy="10" r="2.5"></circle></svg></div><h3>Visit / write to us</h3><p>27 Westbourne Road, Hillingdon, Uxbridge UB8 3AZ, London</p></div>
<div class="aside-card"><div class="small-label">Manufacturing</div><div class="aside-icon"><svg fill="none" height="22" stroke="currentColor" stroke-width="1.8" viewbox="0 0 24 24" width="22"><path d="M3 21V8l6 3V8l6 3V5h6v16H3Z"></path><path d="M7 15h2m3 0h2m3 0h2m-12 3h2m3 0h2m3 0h2"></path></svg></div><h3>Made in Sialkot</h3><p>Our manufacturing base is in Sialkot, Pakistan, supporting the production of your custom teamwear.</p></div>
<div class="aside-card"><div class="small-label">A helpful starting point</div><h3>What should I include?</h3><p>Your sport, product type, team colours, estimated quantity and any deadline or artwork you already have will help us understand your brief.</p><a href="#contact-form">Start your enquiry →</a></div>
</aside>
</div></section>
<section class="contact-steps"><div class="wrap"><div class="sec-head"><div><div class="eyebrow">03 / What happens next</div><h2 class="disp">From your message to match day</h2></div><p>A straightforward process designed to keep your teamwear project moving.</p></div><div class="steps-grid">
<div class="step-card"><div class="num">01</div><h3>Tell us your brief</h3><p>Share your sport, products, colours and estimated quantities.</p></div>
<div class="step-card"><div class="num">02</div><h3>Discuss your design</h3><p>We’ll discuss your requirements and help shape the right direction for your team.</p></div>
<div class="step-card"><div class="num">03</div><h3>Sample &amp; production</h3><p>Review your sample and confirmed details before full production begins.</p></div>
<div class="step-card"><div class="num">04</div><h3>Delivery &amp; reorders</h3><p>Your teamwear is prepared for your team, with reorders for the seasons ahead.</p></div>
</div></div></section>
<section class="contact-bottom"><div class="wrap"><div class="eyebrow">Your teamwear starts here</div><h2 class="disp">Have a team to kit out?</h2><p>Let’s talk about what you need and how we can help bring your team’s identity together.</p><a class="btn" href="#contact-form">Start your enquiry <span aria-hidden="true">→</span></a></div></section>
</main>
@endsection
