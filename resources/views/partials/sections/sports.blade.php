<!-- FIND YOUR SPORT -->
<section id="sports">
  <div class="wrap">
    <div class="sec-head rv">
      <div>
        <div class="eyebrow">01 / The collection</div>
        <h2 class="disp">Find your sport</h2>
      </div>
      <p>A complete range of custom teamwear for clubs, schools, universities and groups across the UK. Performance kit, in your colours, for your sport.</p>
      <a class="btn sm" href="#cats">Explore all sports <svg><use href="#arr"/></svg></a>
    </div>
    <div class="sports">
      @foreach ($sports as $sport)
        <a class="sport rv" href="{{ $sport->href }}">
          <div class="ph">
            @if (!empty($sport->image_path))
              <img
                class="sport-img"
                src="{{ asset($sport->image_path) }}"
                alt="{{ $sport->image_alt ?? $sport->name }}"
                loading="lazy"
                decoding="async"
              >
            @endif
          </div>
          <div class="lbl">
            <h3 class="disp">{{ $sport->name }}</h3>
            <span class="go"><svg><use href="#arr2"/></svg></span>
          </div>
          <i class="bl"></i>
        </a>
      @endforeach
    </div>
  </div>
</section>
