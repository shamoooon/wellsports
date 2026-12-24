@extends('layouts.app')

@section('title', 'How We Work | Well Sports — Custom Teamwear')

@section('content')
@php($story = config('wellsports.sections.story', []))
<style>
.how-work-page {
  --bg-dark: #0b0d10;
  --bg-surface: #12161c;
  --bg-card: #171c24;
  --bg-light: #f4f6f8;
  --white: #ffffff;
  --text-light: #f3f5f7;
  --text-dark: #11151c;
  --text-muted-light: #525d6b;
  --accent: #750505;
  --accent-hover: #560303;
  --accent-text: var(--red-on-dark);
  --text-muted-dark: #b9c2ce;
  --border-dark: rgba(255, 255, 255, 0.1);
  --border-light: rgba(17, 21, 28, 0.12);
  --radius: 6px;
  --container: 1200px;
  --font-display: var(--display);
  --font-body: var(--body);
  font-family: var(--font-body);
  background-color: var(--bg-dark);
  color: var(--text-light);
  line-height: 1.6;
}

.how-work-page .container {
  display: block;
  width: 100%;
  max-width: var(--container);
  margin: 0 auto;
  padding: 0 24px;
}

.how-work-page .eyebrow {
  font-family: var(--font-display);
  font-weight: 700;
  font-style: italic;
  font-size: 0.95rem;
  letter-spacing: 0.08em;
  text-transform: uppercase;
  color: var(--accent-text);
  display: inline-block;
  margin-bottom: 10px;
}

.how-work-page .eyebrow::after {
  display: none;
}

.how-work-page .section-title {
  font-family: var(--font-display);
  font-weight: 800;
  font-style: italic;
  font-size: clamp(2.2rem, 4.5vw, 3.4rem);
  text-transform: uppercase;
  margin-bottom: 14px;
  line-height: 0.98;
}

.how-work-page .section-subtitle {
  font-size: 1.05rem;
  max-width: 640px;
}

.how-work-page .btn {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  gap: 8px;
  font-family: var(--font-display);
  font-weight: 700;
  font-style: italic;
  font-size: 1.05rem;
  letter-spacing: 0.05em;
  text-transform: uppercase;
  padding: 13px 26px;
  border-radius: var(--radius);
  border: 1px solid transparent;
  cursor: pointer;
  transition: transform 0.18s ease, background-color 0.18s ease, border-color 0.18s ease;
}

.how-work-page .btn:hover {
  transform: translateY(-1px);
}

.how-work-page .btn-primary {
  background-color: var(--accent);
  color: var(--white);
}

.how-work-page .btn-primary:hover {
  background-color: var(--accent-hover);
}

.how-work-page .btn-ghost {
  background-color: transparent;
  color: var(--white);
  border-color: rgba(255, 255, 255, 0.28);
}

.how-work-page .btn-ghost:hover {
  border-color: var(--white);
  background-color: rgba(255, 255, 255, 0.06);
}

/* Page Hero */
.how-work-page .page-hero {
  padding: 84px 0 72px;
  background:
    radial-gradient(circle at 85% 20%, rgba(230, 57, 35, 0.16), transparent 48%),
    linear-gradient(180deg, #10141a 0%, var(--bg-dark) 100%);
  border-bottom: 1px solid var(--border-dark);
}

.how-work-page .breadcrumb {
  display: flex;
  gap: 8px;
  font-size: 0.875rem;
  color: var(--text-muted-dark);
  margin-bottom: 18px;
}

.how-work-page .breadcrumb a:hover {
  color: var(--white);
}

.how-work-page .hero-grid {
  display: grid;
  grid-template-columns: 1.35fr 0.85fr;
  gap: 40px;
  align-items: end;
}

.how-work-page .page-hero h1 {
  font-family: var(--font-display);
  font-weight: 800;
  font-style: italic;
  font-size: clamp(3rem, 6.5vw, 4.8rem);
  text-transform: uppercase;
  line-height: 0.94;
  margin-bottom: 18px;
  color: var(--white);
}

.how-work-page .page-hero h1 em {
  color: var(--accent-text);
  font-style: italic;
}

.how-work-page .hero-lead {
  font-size: 1.12rem;
  color: var(--text-muted-dark);
  max-width: 600px;
  margin-bottom: 28px;
}

.how-work-page .hero-actions {
  display: flex;
  flex-wrap: wrap;
  gap: 14px;
}

.how-work-page .hero-highlights {
  background: var(--bg-card);
  border: 1px solid var(--border-dark);
  border-left: 4px solid var(--accent);
  border-radius: var(--radius);
  padding: 24px;
  display: grid;
  gap: 16px;
}

.how-work-page .highlight-item {
  display: flex;
  align-items: baseline;
  justify-content: space-between;
  gap: 16px;
  padding-bottom: 12px;
  border-bottom: 1px solid var(--border-dark);
}

.how-work-page .highlight-item:last-child {
  padding-bottom: 0;
  border-bottom: none;
}

.how-work-page .highlight-label {
  font-size: 0.9rem;
  color: var(--text-muted-dark);
}

.how-work-page .highlight-value {
  font-family: var(--font-display);
  font-weight: 700;
  font-style: italic;
  font-size: 1.25rem;
  color: var(--white);
  text-transform: uppercase;
  text-align: right;
}

/* Step-by-Step Process */
.how-work-page .process-section {
  padding: 88px 0;
  background-color: var(--bg-dark);
}

.how-work-page .section-header {
  margin-bottom: 48px;
}

.how-work-page .section-header .section-subtitle {
  color: var(--text-muted-dark);
}

.how-work-page .steps-grid {
  display: grid;
  grid-template-columns: repeat(3, 1fr);
  gap: 24px;
}

.how-work-page .step-card {
  background: var(--bg-card);
  border: 1px solid var(--border-dark);
  border-radius: var(--radius);
  padding: 28px;
  display: flex;
  flex-direction: column;
  justify-content: space-between;
  position: relative;
  transition: border-color 0.2s ease, transform 0.2s ease;
}

.how-work-page .step-card:hover {
  border-color: rgba(230, 57, 35, 0.55);
  transform: translateY(-3px);
}

.how-work-page .step-top {
  display: flex;
  align-items: center;
  justify-content: space-between;
  margin-bottom: 18px;
}

.how-work-page .step-num {
  font-family: var(--font-display);
  font-weight: 800;
  font-style: italic;
  font-size: 2.4rem;
  color: var(--accent-text);
  line-height: 1;
}

.how-work-page .step-tag {
  font-family: var(--font-display);
  font-weight: 600;
  font-size: 0.85rem;
  letter-spacing: 0.06em;
  text-transform: uppercase;
  color: var(--text-muted-dark);
  background: rgba(255, 255, 255, 0.05);
  padding: 5px 10px;
  border-radius: 4px;
}

.how-work-page .step-card h3 {
  font-family: var(--font-display);
  font-weight: 700;
  font-style: italic;
  font-size: 1.65rem;
  text-transform: uppercase;
  margin-bottom: 10px;
  color: var(--white);
}

.how-work-page .step-card p {
  color: var(--text-muted-dark);
  font-size: 0.96rem;
  margin-bottom: 18px;
}

.how-work-page .step-bullets {
  list-style: none;
  border-top: 1px solid var(--border-dark);
  padding-top: 14px;
  display: grid;
  gap: 6px;
  font-size: 0.88rem;
  color: #c7d0dc;
}

.how-work-page .step-bullets li::before {
  content: "— ";
  color: var(--accent-text);
  font-weight: 700;
}

/* Design and manufacturing split */
.how-work-page .craft-section {
  padding: 88px 0;
  background-color: var(--bg-light);
  color: var(--text-dark);
}

.how-work-page .craft-section .eyebrow {
  color: var(--accent);
}

.how-work-page .craft-section .section-subtitle {
  color: var(--text-muted-light);
}

.how-work-page .split-grid {
  display: grid;
  grid-template-columns: repeat(2, 1fr);
  gap: 28px;
  margin-top: 40px;
}

.how-work-page .craft-panel {
  background: var(--white);
  border: 1px solid var(--border-light);
  border-radius: var(--radius);
  padding: 34px;
  box-shadow: 0 10px 28px rgba(17, 21, 28, 0.05);
}

.how-work-page .craft-panel.featured {
  border-top: 4px solid var(--accent);
}

.how-work-page .craft-panel:not(.featured) {
  border-top: 4px solid var(--text-dark);
}

.how-work-page .craft-panel h3 {
  font-family: var(--font-display);
  font-weight: 800;
  font-style: italic;
  font-size: 2rem;
  text-transform: uppercase;
  margin-bottom: 12px;
  color: var(--text-dark);
}

.how-work-page .craft-panel p {
  color: var(--text-muted-light);
  margin-bottom: 20px;
}

.how-work-page .check-list {
  list-style: none;
  display: grid;
  gap: 10px;
  font-size: 0.96rem;
  font-weight: 500;
}

.how-work-page .check-list li::before {
  content: "✓ ";
  color: var(--accent);
  font-weight: 700;
  margin-right: 4px;
}

/* Who We Outfit */
.how-work-page .audiences-section {
  padding: 84px 0;
  background-color: var(--bg-surface);
  border-top: 1px solid var(--border-dark);
  border-bottom: 1px solid var(--border-dark);
}

.how-work-page .audiences-grid {
  display: grid;
  grid-template-columns: repeat(3, 1fr);
  gap: 20px;
  margin-top: 36px;
}

.how-work-page .audience-box {
  background: var(--bg-card);
  border: 1px solid var(--border-dark);
  border-radius: var(--radius);
  padding: 24px;
}

.how-work-page .audience-box h3 {
  font-family: var(--font-display);
  font-weight: 700;
  font-style: italic;
  font-size: 1.5rem;
  text-transform: uppercase;
  color: var(--white);
  margin-bottom: 8px;
}

.how-work-page .audience-box p {
  color: var(--text-muted-dark);
  font-size: 0.94rem;
}

/* FAQ Section */
.how-work-page .faq-section {
  padding: 88px 0;
  background-color: var(--bg-dark);
}

.how-work-page .faq-list {
  margin-top: 36px;
  display: grid;
  gap: 12px;
  max-width: 900px;
}

.how-work-page .faq-item {
  background: var(--bg-card);
  border: 1px solid var(--border-dark);
  border-radius: var(--radius);
  overflow: hidden;
}

.how-work-page .faq-item summary {
  list-style: none;
  cursor: pointer;
  padding: 20px 24px;
  font-family: var(--font-display);
  font-weight: 700;
  font-size: 1.3rem;
  text-transform: uppercase;
  letter-spacing: 0.02em;
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 16px;
  color: var(--white);
}

.how-work-page .faq-item summary::-webkit-details-marker {
  display: none;
}

.how-work-page .faq-item summary::after {
  content: "+";
  font-family: var(--font-body);
  font-size: 1.4rem;
  font-weight: 500;
  color: var(--accent-text);
  transition: transform 0.2s ease;
}

.how-work-page .faq-item[open] summary::after {
  transform: rotate(45deg);
}

.how-work-page .faq-answer {
  padding: 0 24px 20px;
  color: var(--text-muted-dark);
  font-size: 0.96rem;
  border-top: 1px solid rgba(255, 255, 255, 0.05);
  padding-top: 14px;
}

/* Client story */
.how-work-page .story-body {
  padding: 72px 0;
  background: var(--white);
}

.how-work-page .story-body .prose {
  max-width: 780px;
}

.how-work-page .story-body .has-photo {
  display: grid;
  grid-template-columns: 1.2fr 0.8fr;
  gap: 48px;
  align-items: start;
}

/* CTA Banner */
.how-work-page .cta-banner {
  padding: 76px 0;
  background: linear-gradient(135deg, #9e1f11 0%, var(--accent) 55%, #b82515 100%);
  color: var(--white);
}

.how-work-page .cta-inner {
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 32px;
  flex-wrap: wrap;
}

.how-work-page .cta-banner h2 {
  font-family: var(--font-display);
  font-weight: 800;
  font-style: italic;
  font-size: clamp(2.2rem, 4.5vw, 3.3rem);
  text-transform: uppercase;
  margin-bottom: 6px;
  color: var(--white);
}

.how-work-page .cta-banner p {
  font-size: 1.05rem;
  color: rgba(255, 255, 255, 0.9);
}

.how-work-page .cta-banner .btn-ghost {
  border-color: rgba(255, 255, 255, 0.65);
}

@media (max-width: 992px) {
  .how-work-page .hero-grid,
  .how-work-page .story-body .has-photo,
  .how-work-page .split-grid {
    grid-template-columns: 1fr;
  }

  .how-work-page .steps-grid,
  .how-work-page .audiences-grid {
    grid-template-columns: repeat(2, 1fr);
  }
}

@media (max-width: 640px) {
  .how-work-page .steps-grid,
  .how-work-page .audiences-grid {
    grid-template-columns: 1fr;
  }
}
</style>

<div class="how-work-page">
@if (filled($story['body'] ?? null))
  {{-- The client's own story (Admin → Sections → Our Story) replaces the default page. --}}
  <section class="page-hero">
    <div class="container">
      <div class="breadcrumb">
        <a href="{{ route('home') }}">Home</a>
        <span>/</span>
        <span>How We Work</span>
      </div>
      @if (filled($story['eyebrow'] ?? null))<span class="eyebrow">{{ $story['eyebrow'] }}</span>@endif
      <h1>{!! nl2br(e(($story['title'] ?? null) ?: 'Our Story')) !!}</h1>
    </div>
  </section>
  <section class="story-body">
    <div class="container {{ filled($story['image'] ?? null) ? 'has-photo' : '' }}">
      <div class="prose">{!! render_markdown($story['body']) !!}</div>
      @if (filled($story['image'] ?? null))
        <img src="{{ media_url($story['image']) }}" alt="{{ config('wellsports.brand.name') }}">
      @endif
    </div>
  </section>
@else
  <!-- Hero -->
  <section class="page-hero">
    <div class="container">
      <div class="breadcrumb">
        <a href="{{ route('home') }}">Home</a>
        <span>/</span>
        <span>How We Work</span>
      </div>

      <div class="hero-grid">
        <div>
          <span class="eyebrow">UK Design &bull; Specialist Craftsmanship</span>
          <h1>Built for <em>Performance</em>.<br>Delivered to Your Pitch.</h1>
          <p class="hero-lead">
            From your initial crest and kit colours to precision manufacturing and tracked dispatch across the UK, we make custom teamwear straightforward for clubs, schools, universities, and tour groups.
          </p>
          <div class="hero-actions">
            <a href="#process" class="btn btn-primary">Explore the 6 Steps</a>
            <a href="{{ route('request-a-sample') }}" class="btn btn-ghost">Start a Kit Brief</a>
          </div>
        </div>

        <aside class="hero-highlights" aria-label="Key Workflow Highlights">
          <div class="highlight-item">
            <span class="highlight-label">Design &amp; Account Support</span>
            <span class="highlight-value">UK-Based</span>
          </div>
          <div class="highlight-item">
            <span class="highlight-label">Garment Production</span>
            <span class="highlight-value">Dedicated Production</span>
          </div>
          <div class="highlight-item">
            <span class="highlight-label">Kit Approval</span>
            <span class="highlight-value">Digital Mockups First</span>
          </div>
          <div class="highlight-item">
            <span class="highlight-label">Repeat Orders</span>
            <span class="highlight-value">Archived Patterns &amp; Art</span>
          </div>
        </aside>
      </div>
    </div>
  </section>

  <!-- 6-Step Workflow -->
  <section id="process" class="process-section">
    <div class="container">
      <div class="section-header">
        <span class="eyebrow">Step-by-Step Process</span>
        <h2 class="section-title">How Your Custom Kit Comes Together</h2>
        <p class="section-subtitle">
          Every order follows a structured six-stage workflow so kit managers, coaches, and procurement leads always know what is happening next.
        </p>
      </div>

      <div class="steps-grid">
        <article class="step-card">
          <div>
            <div class="step-top">
              <span class="step-num">01</span>
              <span class="step-tag">Discovery</span>
            </div>
            <h3>Share Your Brief</h3>
            <p>Tell us what sports or activities you are outfitting, your estimated squad or group sizes, target delivery window, and any preferred cuts or fabrics.</p>
          </div>
          <ul class="step-bullets">
            <li>Match shirts, training wear, outerwear &amp; accessories</li>
            <li>Indicative quantities and sizing breakdown</li>
            <li>Clear recommendations tailored to your budget</li>
          </ul>
        </article>

        <article class="step-card">
          <div>
            <div class="step-top">
              <span class="step-num">02</span>
              <span class="step-tag">Visuals</span>
            </div>
            <h3>Digital Mockups</h3>
            <p>We place your club or school crest, sponsor logos, squad numbers, and colour palette onto detailed garment mockups for your committee or team to review.</p>
          </div>
          <ul class="step-bullets">
            <li>Accurate colour matching and crest placement</li>
            <li>Unlimited layout tweaks prior to sign-off</li>
            <li>Home, away, goalkeeper &amp; training alignment</li>
          </ul>
        </article>

        <article class="step-card">
          <div>
            <div class="step-top">
              <span class="step-num">03</span>
              <span class="step-tag">Sign-Off</span>
            </div>
            <h3>Confirm Spec &amp; Sizing</h3>
            <p>Once designs are approved, we lock in final garment specs, fabric weights, personalisation lists, and size runs using UK size charts or sample fittings.</p>
          </div>
          <ul class="step-bullets">
            <li>Verified player names, numbers &amp; initials</li>
            <li>Transparent itemised quote and order summary</li>
            <li>Production slot reserved upon deposit</li>
          </ul>
        </article>

        <article class="step-card">
          <div>
            <div class="step-top">
              <span class="step-num">04</span>
              <span class="step-tag">Production</span>
            </div>
            <h3>Precision Manufacturing</h3>
            <p>Your order moves into dedicated production where skilled pattern cutters, stitchers, and printers craft your kit.</p>
          </div>
          <ul class="step-bullets">
            <li>Sublimation, embroidery, or woven crest application</li>
            <li>Reinforced seams built for repeated match &amp; wash cycles</li>
            <li>Batch-level progress updates from our team</li>
          </ul>
        </article>

        <article class="step-card">
          <div>
            <div class="step-top">
              <span class="step-num">05</span>
              <span class="step-tag">Inspection</span>
            </div>
            <h3>Quality Control</h3>
            <p>Before cartons are sealed, finished garments undergo multi-point checks for stitch integrity, print sharpness, sizing accuracy, and squad list completeness.</p>
          </div>
          <ul class="step-bullets">
            <li>Logo alignment &amp; colour consistency audit</li>
            <li>Squad number and name verification</li>
            <li>Neat folding and protective packing</li>
          </ul>
        </article>

        <article class="step-card">
          <div>
            <div class="step-top">
              <span class="step-num">06</span>
              <span class="step-tag">UK Fulfilment</span>
            </div>
            <h3>Dispatch &amp; Reorders</h3>
            <p>Completed kits are shipped and delivered to your designated UK address. Your approved artwork and grading stay on file for effortless top-ups later in the season.</p>
          </div>
          <ul class="step-bullets">
            <li>Tracked delivery to club, school, or campus</li>
            <li>Fast top-up kits for new starters or late sign-ups</li>
            <li>Consistent look across multi-year cycles</li>
          </ul>
        </article>
      </div>
    </div>
  </section>

  <!-- Design and production -->
  <section class="craft-section">
    <div class="container">
      <div class="section-header">
        <span class="eyebrow">The Well Sports Model</span>
        <h2 class="section-title">Designed in the UK. Built for Performance.</h2>
        <p class="section-subtitle">
          We pair responsive UK communication and branding standards with direct specialist manufacturing—giving teams custom quality without middleman markups.
        </p>
      </div>

      <div class="split-grid">
        <div class="craft-panel featured">
          <h3>UK Design &amp; Coordination</h3>
          <p>
            Working with UK teams means understanding British sizing, fixture calendars, school terms, and how clubs present their identity on and off the pitch.
          </p>
          <ul class="check-list">
            <li>Direct communication in UK time zones</li>
            <li>Mockups tailored to club crests, sponsors &amp; house styles</li>
            <li>Guidance on kit bundles, training layers &amp; matchwear</li>
            <li>Stored digital assets for future seasons</li>
          </ul>
        </div>

        <div class="craft-panel">
          <h3>Specialist Manufacturing</h3>
          <p>
            Generations-deep expertise in sportswear production allows us to deliver durable, custom-made garments across performance and leisure lines.
          </p>
          <ul class="check-list">
            <li>Dedicated cutting, stitching &amp; decorating workflows</li>
            <li>Breathable athletic fabrics and sturdy heavyweight options</li>
            <li>Pre-dispatch quality checks on every batch</li>
            <li>Scalable capacity for squads, schools &amp; large groups</li>
          </ul>
        </div>
      </div>
    </div>
  </section>

  <!-- Who We Outfit -->
  <section class="audiences-section">
    <div class="container">
      <div class="section-header">
        <span class="eyebrow">Tailored By Organisation</span>
        <h2 class="section-title">Who We Work With</h2>
        <p class="section-subtitle">
          Whether you are kitting out a first XI or an entire campus or tour party, we adapt the process to how your organisation operates.
        </p>
      </div>

      <div class="audiences-grid">
        <div class="audience-box">
          <h3>Sports Clubs</h3>
          <p>Cohesive home, away, training, and coaching kits across senior, youth, and academy squads with easy mid-season reorders.</p>
        </div>
        <div class="audience-box">
          <h3>Wholesalers</h3>
          <p>Reliable bulk production, consistent grading, and private-label teamwear supply tailored for UK trade and kit distributors.</p>
        </div>
        <div class="audience-box">
          <h3>Schools &amp; Colleges</h3>
          <p>Smart, hard-wearing PE kit, house shirts, and outerwear that hold up to weekly lessons and inter-school fixtures.</p>
        </div>
        <div class="audience-box">
          <h3>Universities</h3>
          <p>Standout varsity, intramural, and society apparel featuring bold custom graphics, nicknames, and tour editions.</p>
        </div>
        <div class="audience-box">
          <h3>Team Shops</h3>
          <p>Ready-to-order club merchandise, replica shirts, and supporter wear built around your club’s colours and crest.</p>
        </div>
        <div class="audience-box">
          <h3>Events &amp; Groups</h3>
          <p>Coordinated apparel for sports tours, charity challenges, corporate teams, and events delivered on schedule.</p>
        </div>
      </div>
    </div>
  </section>

  <!-- FAQ -->
  <section class="faq-section" id="faq-section">
    <div class="container">
      <div class="section-header">
        <span class="eyebrow">Common Questions</span>
        <h2 class="section-title">Frequently Asked Questions</h2>
        <p class="section-subtitle">
          Quick answers on timelines, customisation, and ordering custom teamwear with Well Sports.
        </p>
      </div>

      <div class="faq-list">
        <details class="faq-item" open>
          <summary>Do we need print-ready artwork before requesting a quote?</summary>
          <div class="faq-answer">
            No. If you have vector logos or brand guidelines, great—send them over. If you only have a basic crest image, colour references, or a rough idea of what you want, our team can help prepare digital mockups so you can see the design clearly before committing.
          </div>
        </details>

        <details class="faq-item">
          <summary>Can we approve designs before production starts?</summary>
          <div class="faq-answer">
            Yes. Nothing goes into manufacturing until you have signed off on the digital mockups, garment specifications, sizes, and any squad names or numbers.
          </div>
        </details>

        <details class="faq-item">
          <summary>How long does the full process take?</summary>
          <div class="faq-answer">
            Lead times depend on order complexity, quantities, and the current production schedule. Sharing your event or season start date early lets us map out mockup approval, manufacturing, and UK delivery windows upfront.
          </div>
        </details>

        <details class="faq-item">
          <summary>Can we order extra items later for new players or students?</summary>
          <div class="faq-answer">
            Yes. Because we keep your approved designs and garment specifications on record, topping up kits for new squad members or students is much faster and keeps your team looking uniform.
          </div>
        </details>
      </div>
    </div>
  </section>

@endif

  <!-- Bottom CTA -->
  <section class="cta-banner">
    <div class="container cta-inner">
      <div>
        <h2>Ready to Kick Off Your Kit?</h2>
        <p>Share your requirements and our team will guide you through mockups, pricing, and timelines.</p>
      </div>
      <div class="hero-actions">
        <a href="{{ route('request-a-sample') }}" class="btn btn-primary" style="background:#0b0d10;color:#fff;">Get a Quote</a>
        <a href="{{ route('home') }}" class="btn btn-ghost">Back to Homepage</a>
      </div>
    </div>
  </section>
</div>
@endsection
