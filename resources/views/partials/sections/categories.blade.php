<!-- CATEGORIES -->
<section class="uni" id="cats">
  <div class="wrap">
    <div class="sec-head rv">
      <div>
        <div class="eyebrow">04 / Products</div>
        <h2 class="disp">Beyond<br>match day</h2>
      </div>
      <p>A wider range of performance wear to keep your team comfortable, prepared and united, on and off the field. Every category, built to order.</p>
      <a class="btn sm" href="{{ route('collection') }}">Explore all categories <svg><use href="#arr"/></svg></a>
    </div>
    <div class="cats">
      @foreach (config('wellsports.categories') as $cat)
        <a class="cat rv" href="{{ $cat['href'] }}">
          <div class="gm">
            <span class="cat-no">{{ $cat['number'] }}</span>
            <img
              class="cat-img"
              src="{{ asset($cat['image']) }}"
              alt="{{ $cat['label'] }} custom teamwear"
              loading="lazy"
              decoding="async"
            >
          </div>
          <div class="cat-foot">
            <div>
              <h3 class="disp">{{ $cat['label'] }}</h3>
              <span class="cat-tag">{{ $cat['tag'] }}</span>
            </div>
            <span class="cat-go" aria-hidden="true"><svg><use href="#arr2"/></svg></span>
          </div>
        </a>
      @endforeach
    </div>
  </div>
</section>
