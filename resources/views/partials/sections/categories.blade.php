<!-- PRODUCTS (category cards until products are published) -->
<section class="uni" id="cats">
  <div class="wrap">
    <div class="sec-head rv">
      <div>
        <div class="eyebrow">04 / Products</div>
        <h2 class="disp">Beyond<br>match day</h2>
      </div>
      <p>A wider range of performance wear to keep your team comfortable, prepared and united, on and off the field. Every {{ $products->isNotEmpty() ? 'product' : 'category' }}, built to order.</p>
      <a class="btn sm" href="{{ $products->isNotEmpty() ? route('products.index') : route('collection') }}">Explore all {{ $products->isNotEmpty() ? 'products' : 'categories' }} <svg><use href="#arr"/></svg></a>
    </div>
    <div class="cats">
      @foreach ($products as $product)
        @include('partials.product-card', ['product' => $product])
      @endforeach
      @foreach ($products->isEmpty() ? $categories : [] as $cat)
        <a class="cat rv" href="{{ $cat->href }}">
          <div class="gm">
            <span class="cat-no">{{ $cat->number }}</span>
            @if ($cat->image_url)
              <img class="cat-img" src="{{ $cat->image_url }}" alt="{{ $cat->image_alt }}" loading="lazy" decoding="async">
            @endif
          </div>
          <div class="cat-foot">
            <div>
              <h3 class="disp">{{ $cat->label }}</h3>
              <span class="cat-tag">{{ $cat->tag }}</span>
            </div>
            <span class="cat-go" aria-hidden="true"><svg><use href="#arr2"/></svg></span>
          </div>
        </a>
      @endforeach
    </div>
  </div>
</section>
