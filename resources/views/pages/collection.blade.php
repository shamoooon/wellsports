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
.collection-hero .eyebrow{color:#e11d24}
.collection-hero h1{font-size:clamp(52px,7vw,92px);margin:22px 0 20px;max-width:760px;line-height:.95;color:#fff}
.collection-hero h1 span{color:#e11d24;display:block}
.collection-hero .intro{color:rgba(255,255,255,.75);font-size:18px;max-width:560px;line-height:1.7}
.collection-hero .hero-actions{display:flex;gap:14px;flex-wrap:wrap;margin-top:30px}
.collection-hero .btn.btn-outline{background:transparent;border-color:rgba(255,255,255,.5);color:#fff}
.collection-hero .btn.btn-outline:hover{background:#fff;color:#111;border-color:#fff}
.collection-hero .hero-art{min-height:310px;position:relative;display:grid;place-items:center}
.collection-hero .hero-art .orbit{position:absolute;width:310px;height:310px;border:1px solid rgba(255,255,255,.18);border-radius:50%}
.collection-hero .hero-art .orbit:before,.collection-hero .hero-art .orbit:after{content:"";position:absolute;border:1px solid rgba(255,255,255,.13);border-radius:50%;inset:24px}
.collection-hero .hero-art .orbit:after{inset:50px}
.collection-hero .hero-art .art-card{position:relative;width:min(100%,360px);padding:30px;background:linear-gradient(145deg,#262626,#101010);border:1px solid rgba(255,255,255,.17);box-shadow:0 30px 80px rgba(0,0,0,.35);transform:rotate(-5deg)}
.collection-hero .hero-art .art-label{font:700 13px 'Barlow Condensed',sans-serif;letter-spacing:.2em;text-transform:uppercase;color:#e11d24}
.collection-hero .hero-art .art-title{font:800 italic clamp(34px,4vw,54px) 'Barlow Condensed',sans-serif;line-height:.92;text-transform:uppercase;margin:18px 0;color:#fff}
.collection-hero .hero-art .art-line{height:3px;width:64px;background:var(--red);margin:20px 0}
.collection-hero .hero-art .art-foot{font-size:12px;letter-spacing:.14em;text-transform:uppercase;color:rgba(255,255,255,.55)}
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
          <a class="btn" href="#filterSidebar">Browse collections <span aria-hidden="true">→</span></a>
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
      <aside class="filter-sidebar" id="filterSidebar" aria-label="Shop categories and product filters">
        <div class="sidebar-head"><h2>Shop &amp; Filter</h2><span>Refine your kit</span></div>
        <div class="filter-group"><h3>Categories <small>06 collections</small></h3><ul class="category-list"><li><a href="#basketball">Basketball<span>→</span></a></li><li><a href="#soccer">Soccer<span>→</span></a></li><li><a href="#netball">Netball<span>→</span></a></li><li><a href="#cricket">Cricket<span>→</span></a></li><li><a href="#rugby">Rugby<span>→</span></a></li><li><a href="#cheerleading">Cheerleading<span>→</span></a></li></ul></div>
        <div class="filter-group"><h3>Product type</h3>
          <label class="filter-option"><input type="checkbox"> Match kits <em>(12)</em></label>
          <label class="filter-option"><input type="checkbox"> Training wear <em>(08)</em></label>
          <label class="filter-option"><input type="checkbox"> Team uniforms <em>(06)</em></label>
          <label class="filter-option"><input type="checkbox"> Accessories <em>(04)</em></label>
        </div>
        <div class="filter-group"><h3>Size</h3>
          <label class="filter-option"><input type="checkbox"> Youth <em> </em></label>
          <label class="filter-option"><input type="checkbox"> Adult XS–S</label>
          <label class="filter-option"><input type="checkbox"> Adult M–L</label>
          <label class="filter-option"><input type="checkbox"> Adult XL–3XL</label>
        </div>
        <div class="filter-group"><h3>Colour</h3><div class="filter-colours"><button class="colour-swatch red" aria-label="Red"></button><button class="colour-swatch black" aria-label="Black"></button><button class="colour-swatch white" aria-label="White"></button><button class="colour-swatch blue" aria-label="Blue"></button><button class="colour-swatch navy" aria-label="Navy"></button><button class="colour-swatch green" aria-label="Green"></button></div></div>
        <div class="filter-group"><h3>Budget</h3><div class="price-inputs"><input type="number" placeholder="Min £" aria-label="Minimum price"><input type="number" placeholder="Max £" aria-label="Maximum price"></div></div>
        <div class="filter-group"><h3>Availability</h3><label class="filter-option"><input type="checkbox"> Made to order</label><label class="filter-option"><input type="checkbox"> Ready to dispatch</label></div>
        <div class="filter-group"><a href="#" class="clear-filters" id="clearFilters">Clear all filters ↗</a></div>
      </aside>
      <div class="collection-content">
        <div class="collection-toolbar">
          <div class="result-count"><strong>Our collections</strong> <span>· 6 featured products</span></div>
          <div class="toolbar-actions"><button class="mobile-filter" id="mobileFilter" aria-expanded="false">☷ Filters</button><label for="sortProducts">Sort by</label><select id="sortProducts"><option>Featured</option><option>Name: A to Z</option><option>Name: Z to A</option></select></div>
        </div>
        <div class="product-grid" id="productGrid"><article class="product-card" id="basketball" data-category="basketball">
      <a class="product-visual visual-1" href="{{ route('request-a-sample') }}" aria-label="Enquire about Basketball Match Jersey">
        <span class="visual-tag">WELL SPORTS · 01</span>
        <svg class="jersey-art" viewBox="0 0 220 230" role="img" aria-label="Teamwear product illustration"><path d="M72 22 94 17q16 20 32 0l22 5 54 35-23 48-27-14v112H68V91l-27 14-23-48z" fill="currentColor"/><path d="M94 17q16 20 32 0l12 4q-8 31-28 31T82 21z" fill="#fff" opacity=".88"/><path d="M68 91h84M68 202h84" stroke="#fff" stroke-width="3" opacity=".55"/><path d="M106 90h12v38h-12z" fill="#fff" opacity=".9"/></svg>
        <span class="visual-caption">Custom teamwear</span>
      </a>
      <div class="product-info"><div class="product-meta"><span>Basketball</span><span>Made to order</span></div><h3><a href="{{ route('request-a-sample') }}">Basketball Match Jersey</a></h3><p>Custom sublimated jersey</p><a class="product-link" href="{{ route('request-a-sample') }}">Enquire about this product <b>↗</b></a></div>
    </article><article class="product-card" id="soccer" data-category="soccer">
      <a class="product-visual visual-2" href="{{ route('request-a-sample') }}" aria-label="Enquire about Soccer Team Kit">
        <span class="visual-tag">WELL SPORTS · 02</span>
        <svg class="jersey-art" viewBox="0 0 220 230" role="img" aria-label="Teamwear product illustration"><path d="M72 22 94 17q16 20 32 0l22 5 54 35-23 48-27-14v112H68V91l-27 14-23-48z" fill="currentColor"/><path d="M94 17q16 20 32 0l12 4q-8 31-28 31T82 21z" fill="#fff" opacity=".88"/><path d="M68 91h84M68 202h84" stroke="#fff" stroke-width="3" opacity=".55"/><path d="M106 90h12v38h-12z" fill="#fff" opacity=".9"/></svg>
        <span class="visual-caption">Custom teamwear</span>
      </a>
      <div class="product-info"><div class="product-meta"><span>Soccer</span><span>Made to order</span></div><h3><a href="{{ route('request-a-sample') }}">Soccer Team Kit</a></h3><p>Match shirt &amp; shorts</p><a class="product-link" href="{{ route('request-a-sample') }}">Enquire about this product <b>↗</b></a></div>
    </article><article class="product-card" id="netball" data-category="netball">
      <a class="product-visual visual-3" href="{{ route('request-a-sample') }}" aria-label="Enquire about Netball Dress">
        <span class="visual-tag">WELL SPORTS · 03</span>
        <svg class="jersey-art" viewBox="0 0 220 230" role="img" aria-label="Teamwear product illustration"><path d="M72 22 94 17q16 20 32 0l22 5 54 35-23 48-27-14v112H68V91l-27 14-23-48z" fill="currentColor"/><path d="M94 17q16 20 32 0l12 4q-8 31-28 31T82 21z" fill="#fff" opacity=".88"/><path d="M68 91h84M68 202h84" stroke="#fff" stroke-width="3" opacity=".55"/><path d="M106 90h12v38h-12z" fill="#fff" opacity=".9"/></svg>
        <span class="visual-caption">Custom teamwear</span>
      </a>
      <div class="product-info"><div class="product-meta"><span>Netball</span><span>Made to order</span></div><h3><a href="{{ route('request-a-sample') }}">Netball Dress</a></h3><p>Performance matchwear</p><a class="product-link" href="{{ route('request-a-sample') }}">Enquire about this product <b>↗</b></a></div>
    </article><article class="product-card" id="cricket" data-category="cricket">
      <a class="product-visual visual-4" href="{{ route('request-a-sample') }}" aria-label="Enquire about Cricket Playing Shirt">
        <span class="visual-tag">WELL SPORTS · 04</span>
        <svg class="jersey-art" viewBox="0 0 220 230" role="img" aria-label="Teamwear product illustration"><path d="M72 22 94 17q16 20 32 0l22 5 54 35-23 48-27-14v112H68V91l-27 14-23-48z" fill="currentColor"/><path d="M94 17q16 20 32 0l12 4q-8 31-28 31T82 21z" fill="#fff" opacity=".88"/><path d="M68 91h84M68 202h84" stroke="#fff" stroke-width="3" opacity=".55"/><path d="M106 90h12v38h-12z" fill="#fff" opacity=".9"/></svg>
        <span class="visual-caption">Custom teamwear</span>
      </a>
      <div class="product-info"><div class="product-meta"><span>Cricket</span><span>Made to order</span></div><h3><a href="{{ route('request-a-sample') }}">Cricket Playing Shirt</a></h3><p>Custom club cricketwear</p><a class="product-link" href="{{ route('request-a-sample') }}">Enquire about this product <b>↗</b></a></div>
    </article><article class="product-card" id="rugby" data-category="rugby">
      <a class="product-visual visual-5" href="{{ route('request-a-sample') }}" aria-label="Enquire about Rugby Match Shirt">
        <span class="visual-tag">WELL SPORTS · 05</span>
        <svg class="jersey-art" viewBox="0 0 220 230" role="img" aria-label="Teamwear product illustration"><path d="M72 22 94 17q16 20 32 0l22 5 54 35-23 48-27-14v112H68V91l-27 14-23-48z" fill="currentColor"/><path d="M94 17q16 20 32 0l12 4q-8 31-28 31T82 21z" fill="#fff" opacity=".88"/><path d="M68 91h84M68 202h84" stroke="#fff" stroke-width="3" opacity=".55"/><path d="M106 90h12v38h-12z" fill="#fff" opacity=".9"/></svg>
        <span class="visual-caption">Custom teamwear</span>
      </a>
      <div class="product-info"><div class="product-meta"><span>Rugby</span><span>Made to order</span></div><h3><a href="{{ route('request-a-sample') }}">Rugby Match Shirt</a></h3><p>Durable matchday kit</p><a class="product-link" href="{{ route('request-a-sample') }}">Enquire about this product <b>↗</b></a></div>
    </article><article class="product-card" id="cheerleading" data-category="cheerleading">
      <a class="product-visual visual-6" href="{{ route('request-a-sample') }}" aria-label="Enquire about Cheerleading Uniform">
        <span class="visual-tag">WELL SPORTS · 06</span>
        <svg class="jersey-art" viewBox="0 0 220 230" role="img" aria-label="Teamwear product illustration"><path d="M72 22 94 17q16 20 32 0l22 5 54 35-23 48-27-14v112H68V91l-27 14-23-48z" fill="currentColor"/><path d="M94 17q16 20 32 0l12 4q-8 31-28 31T82 21z" fill="#fff" opacity=".88"/><path d="M68 91h84M68 202h84" stroke="#fff" stroke-width="3" opacity=".55"/><path d="M106 90h12v38h-12z" fill="#fff" opacity=".9"/></svg>
        <span class="visual-caption">Custom teamwear</span>
      </a>
      <div class="product-info"><div class="product-meta"><span>Cheerleading</span><span>Made to order</span></div><h3><a href="{{ route('request-a-sample') }}">Cheerleading Uniform</a></h3><p>Made-to-order team uniform</p><a class="product-link" href="{{ route('request-a-sample') }}">Enquire about this product <b>↗</b></a></div>
    </article></div>
        <div class="pagination" aria-label="Pagination"><a class="current" href="#">1</a></div>
        <div class="collection-cta"><div><h2>Make your team stand out</h2><p>Tell us your sport, colours and quantities. We’ll help bring your custom teamwear to life.</p></div><a class="btn" href="{{ route('request-a-sample') }}">Request a quote <svg><use href="#arr"/></svg></a></div>
      </div>
    </div>
  </section>
@endsection
