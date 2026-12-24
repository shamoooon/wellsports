@extends('layouts.app')

@section('title', 'Well Sports | Custom Teamwear for UK Teams')

@section('content')
<style>
.collection-hero{position:relative;overflow:hidden;background:#111;color:#fff;padding:92px 0 86px;isolation:isolate;border-bottom:0}
.collection-hero:before{content:"";position:absolute;inset:0;background:linear-gradient(105deg,rgba(10,10,10,.97) 0%,rgba(10,10,10,.91) 48%,rgba(10,10,10,.55) 100%),radial-gradient(circle at 82% 30%,rgba(117,5,5,.52),transparent 34%);z-index:-1}
.collection-hero:after{content:"";position:absolute;right:-4%;top:-28%;width:48%;height:160%;border:1px solid rgba(255,255,255,.11);transform:rotate(22deg);z-index:-1;background:none;font-size:0}
.collection-hero .wrap{position:relative;display:grid;grid-template-columns:1.08fr .92fr;gap:56px;align-items:center}
.collection-hero .breadcrumb{color:rgba(255,255,255,.55);margin-bottom:14px}
.collection-hero .breadcrumb a:hover{color:#fff}
.collection-hero .eyebrow{color:var(--red-on-dark)}
.collection-hero h1{font-size:clamp(52px,7vw,92px);margin:22px 0 20px;max-width:760px;line-height:.95;color:#fff}
.collection-hero h1 span{color:var(--red-on-dark);display:block}
.collection-hero .intro{color:rgba(255,255,255,.88);font-size:18px;max-width:560px;line-height:1.7}
.collection-hero .hero-actions{display:flex;gap:14px;flex-wrap:wrap;margin-top:30px}
.collection-hero .btn.btn-outline{background:transparent;border-color:rgba(255,255,255,.5);color:#fff}
.collection-hero .btn.btn-outline:hover{background:#fff;color:#111;border-color:#fff}
.collection-hero .hero-art{min-height:310px;position:relative;display:grid;place-items:center}
.collection-hero .hero-art .orbit{position:absolute;width:310px;height:310px;border:1px solid rgba(255,255,255,.18);border-radius:50%}
.collection-hero .hero-art .orbit:before,.collection-hero .hero-art .orbit:after{content:"";position:absolute;border:1px solid rgba(255,255,255,.13);border-radius:50%;inset:24px}
.collection-hero .hero-art .orbit:after{inset:50px}
.collection-hero .hero-art .art-card{position:relative;width:min(100%,360px);padding:30px;background:linear-gradient(145deg,#2b2b2b,#171717);border:1px solid rgba(255,255,255,.32);box-shadow:0 30px 80px rgba(0,0,0,.35);transform:rotate(-5deg)}
.collection-hero .hero-art .art-label{font:700 13px 'Barlow Condensed',sans-serif;letter-spacing:.2em;text-transform:uppercase;color:var(--red-on-dark)}
.collection-hero .hero-art .art-title{font:800 italic clamp(34px,4vw,54px) 'Barlow Condensed',sans-serif;line-height:.92;text-transform:uppercase;margin:18px 0;color:#fff}
.collection-hero .hero-art .art-line{height:3px;width:64px;background:var(--red);margin:20px 0}
.collection-hero .hero-art .art-foot{font-size:12px;letter-spacing:.14em;text-transform:uppercase;color:rgba(255,255,255,.8)}
@media(max-width:900px){.collection-hero .wrap{grid-template-columns:1fr;gap:24px}.collection-hero .hero-art{min-height:240px}.collection-hero .hero-art .orbit{width:250px;height:250px}}
@media(max-width:600px){.collection-hero{padding:65px 0 58px}.collection-hero h1{font-size:56px}.collection-hero .hero-art{min-height:210px}.collection-hero .hero-art .art-card{max-width:290px;padding:22px}}
</style>
  <section class="collection-hero">
    <div class="wrap">
      <div class="hero-copy">
        <div class="breadcrumb"><a href="{{ route('home') }}">Home</a><span>/</span><span>Collections</span></div>
        <div class="eyebrow">WELL SPORTS · THE COLLECTION</div>
        <h1 class="disp">Find your <span>teamwear</span></h1>
        <p class="intro">Explore our six core sports collections. Custom match kits, team uniforms and performance wear, made around your club’s colours and identity.</p>
        <div class="hero-actions">
          <a class="btn" href="#collection-products">Browse collections <span aria-hidden="true">→</span></a>
          <a class="btn btn-outline" href="{{ route('request-a-sample') }}">Request a sample</a>
        </div>
      </div>
      <div aria-hidden="true" class="hero-art">
        <div class="orbit"></div>
        <div class="art-card">
          <div class="art-label">WELL SPORTS · 06 SPORTS</div>
          <div class="art-title">Match kits,<br>Training wear</div>
          <div class="art-line"></div>
          <div class="art-foot">Designed in the UK · Made for your team</div>
        </div>
      </div>
    </div>
  </section>
  <section class="collection-main">
    <div class="wrap collection-layout">
      <aside class="filter-sidebar" id="filterSidebar" aria-label="Shop categories and sports">
        <div class="sidebar-head"><h2>Shop &amp; Filter</h2></div>
        @if ($categories->isNotEmpty())
          <div class="filter-group">
            <h3>Categories</h3>
            <ul class="category-list">
              @foreach ($categories as $category)
                <li><a href="{{ $category->url }}">{{ $category->name }}<span aria-hidden="true">→</span></a></li>
              @endforeach
            </ul>
          </div>
        @endif
        @if ($sports->isNotEmpty())
          <div class="filter-group">
            <h3>Sports</h3>
            <ul class="category-list">
              @foreach ($sports as $sport)
                <li><a href="{{ route('sports.show', $sport) }}">{{ $sport->name }}<span aria-hidden="true">→</span></a></li>
              @endforeach
            </ul>
          </div>
        @endif
      </aside>
      <div class="collection-content" id="collection-products">
        <div class="collection-toolbar">
          <div class="result-count"><strong>Our collections</strong> <span>· {{ $products->count() }} {{ Str::plural('product', $products->count()) }}</span></div>
          <div class="toolbar-actions">
            <button class="mobile-filter" id="mobileFilter" type="button" aria-controls="filterSidebar" aria-expanded="false">☷ Filters</button>
            @if ($products->isNotEmpty())
              <label for="sortProducts">Sort by</label>
              <select id="sortProducts"><option>Featured</option><option>Name: A to Z</option><option>Name: Z to A</option></select>
            @endif
          </div>
        </div>
        @if ($products->isNotEmpty())
          <div class="product-grid" id="productGrid">
            @foreach ($products as $product)
              <div data-catalogue-order="{{ $loop->index }}">
                @include('partials.product-card', ['product' => $product])
              </div>
            @endforeach
          </div>
        @else
          <p>No products are available yet.</p>
        @endif
        <div class="collection-cta"><div><h2>Make your team stand out</h2><p>Tell us your sport, colours and quantities. We’ll help bring your custom teamwear to life.</p></div><a class="btn" href="{{ route('request-a-sample') }}">Request a quote <svg><use href="#arr"/></svg></a></div>
      </div>
    </div>
  </section>
@endsection
