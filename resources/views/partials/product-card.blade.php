<a class="cat pcard rv" href="{{ $product->url }}">
  <div class="gm">
    @if ($product->is_featured)<span class="cat-no">Featured</span>@endif
    @if ($product->image_url)
      <img class="cat-img" src="{{ $product->image_url }}" alt="{{ $product->image_alt }}" loading="lazy" decoding="async">
    @endif
  </div>
  <div class="cat-foot">
    <div>
      <h3 class="disp">{{ $product->name }}</h3>
      <span class="cat-tag">
        @if ($product->category){{ $product->category->name }}@endif
        @if ($product->moq) · MOQ {{ $product->moq }}@endif
        @if (config('wellsports.catalogue.show_prices') && $product->formattedPrice()) · From {{ $product->formattedPrice() }}@endif
      </span>
    </div>
    <span class="cat-go" aria-hidden="true"><svg><use href="#arr2"/></svg></span>
  </div>
</a>
