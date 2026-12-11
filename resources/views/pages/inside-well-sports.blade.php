@extends('layouts.app')

@section('title', 'Inside Well Sports | Custom Teamwear Craftsmanship')
@section('description', 'Go behind the kit with Well Sports — performance fabrics, full sublimation, precision stitching and quality control.')

@section('content')
  <section class="col-hero">
    <div class="wrap">
      <div class="eyebrow nol">Our Story · 02 / Inside Well Sports</div>
      <h1 class="disp">Behind<br><span>The Kit</span></h1>
      <p class="col-lead">Every garment starts with breathable athletic fabrics, colourfast sublimation and reinforced stitching built to outlast a full season of match days.</p>
      <div class="col-stats">
        <div><strong>165–260</strong><span>GSM Technical Fabrics</span></div>
        <div><strong>3-Point</strong><span>Quality Inspection</span></div>
        <div><strong>Fade-Free</strong><span>Full Sublimation</span></div>
        <div><strong>UK</strong><span>Dedicated Team Support</span></div>
      </div>
    </div>
  </section>

  <section class="media">
    <div class="wrap">
      <div class="grid">
        <div>
          <img class="media-img" src="{{ asset('images/media/behind-the-kit.jpg') }}" alt="Behind the kit brand film thumbnail" loading="eager" decoding="async">
        </div>
        <div>
          <img class="media-img" src="{{ asset('images/media/fabric-detail.jpg') }}" alt="Breathable performance fabric detail" loading="lazy" decoding="async">
          <span class="cap">Fabric detail</span>
        </div>
        <div>
          <img class="media-img" src="{{ asset('images/media/stitching.jpg') }}" alt="Precision sportswear stitching" loading="lazy" decoding="async">
          <span class="cap">Stitching</span>
        </div>
      </div>
    </div>
  </section>

  <section class="craft-sec">
    <div class="wrap">
      <div class="sec-head">
        <div>
          <div class="eyebrow">Craftsmanship</div>
          <h2 class="disp">Built for the game</h2>
        </div>
        <p>Select a discipline below to see the exact materials and construction standards used across our range.</p>
        <a class="btn sm" href="{{ route('how-we-work') }}">How we work <svg><use href="#arr"/></svg></a>
      </div>

      <div class="craft-tabs" id="craft-tabs" role="tablist">
        <button type="button" class="col-tab act" data-panel="fabrics" role="tab" aria-selected="true">Fabrics &amp; Breathability</button>
        <button type="button" class="col-tab" data-panel="sublimation" role="tab" aria-selected="false">Sublimation &amp; Crests</button>
        <button type="button" class="col-tab" data-panel="stitching" role="tab" aria-selected="false">Stitching &amp; Durability</button>
        <button type="button" class="col-tab" data-panel="qc" role="tab" aria-selected="false">Quality Control</button>
      </div>

      <div class="craft-panels" id="craft-panels">
        <div class="craft-panel act" data-panel="fabrics">
          <h3 class="disp">Moisture-wicking technical weaves</h3>
          <p>We match fabric weight to the demands of each sport — 150–170gsm micro-mesh and interlock for soccer, cricket and basketball, up to 260gsm heavyweight poly for rugby contact.</p>
        </div>
        <div class="craft-panel" data-panel="sublimation">
          <h3 class="disp">Permanent dye-sublimated colour</h3>
          <p>Graphics, sponsor logos, player names and squad numbers are infused directly into the yarn so they never crack, peel or fade in the wash.</p>
        </div>
        <div class="craft-panel" data-panel="stitching">
          <h3 class="disp">Flatlock &amp; bartack reinforcement</h3>
          <p>High-stress zones — rugby collars, gussets and side seams — are reinforced with bartack stitching and smooth flatlock seams to prevent chafing.</p>
        </div>
        <div class="craft-panel" data-panel="qc">
          <h3 class="disp">Three-stage pre-dispatch inspection</h3>
          <p>Every order is checked for Pantone colour accuracy, crest alignment and size-run completeness before leaving production.</p>
        </div>
      </div>
    </div>
  </section>

  <section class="col-cta">
    <div class="wrap">
      <div>
        <div class="eyebrow nol">Start your project</div>
        <h2 class="disp">Experience the<br>fabric first-hand</h2>
      </div>
      <div class="col-cta-actions">
        <a class="btn" href="{{ route('home') }}#enquiry">Request a sample <svg><use href="#arr"/></svg></a>
        <a class="btn ghost" href="{{ route('collection') }}">View collection</a>
      </div>
    </div>
  </section>
@endsection
