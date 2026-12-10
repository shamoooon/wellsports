<!-- PROCESS -->
@php($head = config('wellsports.sections.process'))
<section class="process" id="process">
  <div class="wrap">
    <div class="sec-head rv" style="grid-template-columns:1fr 1fr">
      <div>
        <div class="eyebrow">{{ $head['eyebrow'] }}</div>
        <h2 class="disp">{!! nl2br(e($head['title']), false) !!}</h2>
      </div>
      <p>{{ $head['intro'] }}</p>
    </div>
    <div class="steps">
      @foreach (config('wellsports.process_steps') as $step)
        <div class="step rv">
          <div class="no">{{ $step['number'] ?? str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</div>
          <h3 class="disp">{{ $step['title'] }}</h3>
          <p>{{ $step['description'] }}</p>
        </div>
      @endforeach
    </div>
  </div>
</section>
