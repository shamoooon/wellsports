<!-- PROCESS -->
<section class="process" id="process">
  <div class="wrap">
    <div class="sec-head rv" style="grid-template-columns:1fr 1fr">
      <div>
        <div class="eyebrow">03 / How it works</div>
        <h2 class="disp">From first enquiry<br>to match day</h2>
      </div>
      <p>A clear four-step process, so you always know where your order is.</p>
    </div>
    <div class="steps">
      @foreach (config('wellsports.process_steps') as $step)
        <div class="step rv">
          <div class="no">{{ $step['number'] }}</div>
          <h3 class="disp">{{ $step['title'] }}</h3>
          <p>{{ $step['description'] }}</p>
        </div>
      @endforeach
    </div>
  </div>
</section>
