@extends('layouts.app')

@section('title', 'Size Guide | Well Sports — Custom Teamwear for UK Teams')

@section('content')
<style>
/* Size Guide page styles — preserves global header/footer */
.size-guide-page .page-hero > .wrap,
.size-guide-page section.band > .wrap{display:block;max-width:var(--wrap);margin:0 auto;padding:0 32px}
.size-guide-page .eyebrow.light{color:#fff}
.size-guide-page .eyebrow.light::after{background:rgba(255,255,255,.45)}
.size-guide-page .btn.ghost-light{background:transparent;color:#fff;border-color:rgba(255,255,255,.55)}
.size-guide-page .btn.ghost-light:hover{background:#fff;color:var(--ink);border-color:#fff}

/* Page Hero / Banner */
.page-hero{background:var(--ink);color:#fff;padding:64px 0 56px;border-bottom:4px solid var(--red);position:relative;overflow:hidden}
.page-hero::before{content:"FIT";position:absolute;right:-24px;top:50%;transform:translateY(-50%);font-family:var(--display);font-weight:800;font-style:italic;font-size:240px;line-height:.8;color:rgba(255,255,255,.035);pointer-events:none;user-select:none}
.page-hero .breadcrumb{display:flex;align-items:center;gap:10px;font-family:var(--display);font-size:13px;letter-spacing:.14em;text-transform:uppercase;color:rgba(255,255,255,.65);margin-bottom:18px}
.page-hero .breadcrumb a:hover{color:#fff}
.page-hero-grid{display:grid;grid-template-columns:1.35fr .65fr;gap:40px;align-items:end;position:relative;z-index:1}
.page-hero h1{font-size:clamp(46px,6.5vw,78px);margin:14px 0 18px;color:#fff}
.page-hero h1 em{color:var(--red-on-dark);font-style:italic}
.page-hero p.lead{color:rgba(255,255,255,.82);font-size:17px;max-width:620px}
.hero-meta{background:rgba(255,255,255,.05);border:1px solid rgba(255,255,255,.14);border-left:3px solid var(--red);padding:22px 24px}
.hero-meta .k{font-family:var(--display);font-size:12px;letter-spacing:.16em;text-transform:uppercase;color:rgba(255,255,255,.6)}
.hero-meta .v{font-family:var(--display);font-weight:800;font-style:italic;font-size:24px;text-transform:uppercase;margin:4px 0 8px;color:#fff}
.hero-meta .d{font-size:13.5px;color:rgba(255,255,255,.75);line-height:1.45}

/* Sections */
section.band{padding:76px 0;border-bottom:1px solid var(--line)}
section.band.soft{background:var(--soft)}
section.band.dark{background:var(--ink);color:#fff;border-bottom:none}
.size-guide-page .sec-head{display:flex;justify-content:space-between;align-items:flex-end;gap:24px;margin-bottom:36px;flex-wrap:wrap}
.size-guide-page .sec-head h2{font-size:clamp(34px,4.5vw,52px);margin-top:10px}
.size-guide-page .sec-head .note{max-width:420px;color:var(--ink-2);font-size:15px}

/* Controls bar: Category tabs + CM/IN toggle */
.controls-bar{display:flex;justify-content:space-between;align-items:center;gap:20px;flex-wrap:wrap;background:#fff;border:1px solid var(--line);padding:14px 18px;margin-bottom:28px}
.tab-group{display:flex;flex-wrap:wrap;gap:8px}
.tab-btn{font-family:var(--display);font-weight:700;text-transform:uppercase;letter-spacing:.08em;font-size:15px;padding:10px 18px;background:var(--soft);color:var(--ink-2);border:1px solid var(--line);cursor:pointer;transition:.2s}
.tab-btn:hover{border-color:var(--ink);color:var(--ink)}
.tab-btn.active{background:var(--red);color:#fff;border-color:var(--red)}

.unit-switch{display:inline-flex;align-items:center;background:var(--soft);border:1px solid var(--line);padding:3px}
.unit-btn{font-family:var(--display);font-weight:700;text-transform:uppercase;letter-spacing:.1em;font-size:14px;padding:7px 14px;background:transparent;color:var(--ink-2);border:none;cursor:pointer;transition:.2s}
.unit-btn.active{background:var(--ink);color:#fff}

/* Fit profile cards */
.fit-strip{display:grid;grid-template-columns:repeat(3,1fr);gap:20px;margin-bottom:32px}
.fit-card{background:#fff;border:1px solid var(--line);border-top:3px solid var(--ink);padding:20px 22px}
.fit-card.featured{border-top-color:var(--red)}
.fit-card .tag{font-family:var(--display);font-weight:700;font-size:12px;letter-spacing:.15em;text-transform:uppercase;color:var(--red)}
.fit-card h3{font-family:var(--display);font-weight:800;font-style:italic;font-size:24px;text-transform:uppercase;margin:4px 0 8px}
.fit-card p{font-size:14.5px;color:var(--ink-2)}

/* Size table */
.table-wrap{background:#fff;border:1px solid var(--line);overflow-x:auto}
table.size-table{width:100%;border-collapse:collapse;min-width:680px;text-align:left}
table.size-table thead th{background:var(--ink);color:#fff;font-family:var(--display);font-weight:700;font-style:italic;text-transform:uppercase;letter-spacing:.08em;font-size:16px;padding:15px 18px;border-right:1px solid rgba(255,255,255,.1)}
table.size-table thead th:first-child{background:var(--red)}
table.size-table tbody tr{border-bottom:1px solid var(--line);transition:background .18s}
table.size-table tbody tr:nth-child(even){background:#fafafa}
table.size-table tbody tr:hover{background:#fff4f4}
table.size-table tbody td{padding:14px 18px;font-size:15px;color:var(--ink-2);border-right:1px solid var(--line)}
table.size-table tbody td:first-child{font-family:var(--display);font-weight:800;font-style:italic;font-size:19px;color:var(--ink)}
.table-footnote{display:flex;justify-content:space-between;align-items:center;gap:16px;flex-wrap:wrap;margin-top:14px;font-size:13.5px;color:var(--mute)}

/* How to measure grid */
.measure-grid{display:grid;grid-template-columns:1fr 1.2fr;gap:36px;align-items:start}
.diagram-box{background:var(--soft);border:1px solid var(--line);padding:28px}
.diagram-card{background:#fff;border:1px solid var(--line);padding:24px;display:grid;grid-template-columns:180px 1fr;gap:24px;align-items:center}
.silhouette-svg{width:180px;height:220px;margin:0 auto}
.measure-steps{display:grid;grid-template-columns:repeat(2,1fr);gap:18px}
.step-item{background:#fff;border:1px solid var(--line);padding:22px;position:relative}
.step-num{font-family:var(--display);font-weight:800;font-style:italic;font-size:32px;line-height:1;color:var(--red);margin-bottom:8px}
.step-item h3{font-family:var(--display);font-weight:700;font-size:20px;text-transform:uppercase;letter-spacing:.03em;margin-bottom:6px}
.step-item p{font-size:14.5px;color:var(--ink-2)}

/* Squad & Club ordering block */
.club-grid{display:grid;grid-template-columns:1.15fr .85fr;gap:36px;align-items:center}
.club-points{display:grid;grid-template-columns:1fr 1fr;gap:18px;margin-top:24px}
.club-point{border-left:2px solid var(--red-l);padding-left:16px}
.club-point h4{font-family:var(--display);font-weight:700;font-size:19px;text-transform:uppercase;letter-spacing:.04em;margin-bottom:4px;color:#fff}
.club-point p{font-size:14px;color:rgba(255,255,255,.76)}
.cta-panel{background:var(--red);padding:36px 32px;color:#fff}
.cta-panel h3{font-size:38px;margin:10px 0 12px;color:#fff}
.cta-panel p{color:rgba(255,255,255,.9);font-size:15px;margin-bottom:24px}
.cta-panel .btn{background:var(--ink);border-color:var(--ink)}
.cta-panel .btn:hover{background:#000;border-color:#000}

@media(max-width:960px){
  .page-hero-grid,.measure-grid,.club-grid,.fit-strip{grid-template-columns:1fr}
}
@media(max-width:600px){
  .measure-steps,.club-points{grid-template-columns:1fr}
  .diagram-card{grid-template-columns:1fr;text-align:center}
}
</style>

<div class="size-guide-page">
  <!-- Page Hero -->
  <section class="page-hero">
    <div class="wrap">
      <div class="breadcrumb">
        <a href="{{ route('home') }}">Home</a>
        <span>/</span>
        <span>Size Guide</span>
      </div>
      <div class="page-hero-grid">
        <div>
          <div class="eyebrow light">Official Garment Fit &amp; Spec</div>
          <h1 class="disp">TEAMWEAR <em>SIZE GUIDE</em></h1>
          <p class="lead">Built for movement on the pitch, court, and track. Use our garment charts below to lock in consistent sizing across your full squad—from senior match kit to junior school and university orders.</p>
        </div>
        <div class="hero-meta">
          <div class="k">Between Sizes Tip</div>
          <div class="v">Size Up For Layering</div>
          <p class="d">If a player sits between two measurements—or wears base layers underneath—select the larger size for unrestricted range of motion.</p>
        </div>
      </div>
    </div>
  </section>

  <!-- Section 1: Interactive Size Charts -->
  <section class="band soft" id="charts">
    <div class="wrap">
      <div class="sec-head">
        <div>
          <div class="eyebrow">Garment Specifications</div>
          <h2 class="disp">CHOOSE YOUR <em>KIT CATEGORY</em></h2>
        </div>
        <p class="note">Switch between kit categories and toggle between centimetres (cm) and inches (in) to match your squad measurement sheet.</p>
      </div>

      <!-- Controls -->
      <div class="controls-bar">
        <div class="tab-group" role="tablist" aria-label="Garment categories">
          <button type="button" class="tab-btn active" data-category="shirts">Match Shirts &amp; Jerseys</button>
          <button type="button" class="tab-btn" data-category="tops">Training Tops &amp; Jackets</button>
          <button type="button" class="tab-btn" data-category="bottoms">Shorts &amp; Track Bottoms</button>
          <button type="button" class="tab-btn" data-category="junior">Youth &amp; Junior Kit</button>
        </div>

        <div class="unit-switch" role="group" aria-label="Measurement units">
          <button type="button" class="unit-btn active" data-unit="cm">CM</button>
          <button type="button" class="unit-btn" data-unit="in">IN</button>
        </div>
      </div>

      <!-- Fit Profiles -->
      <div class="fit-strip">
        <div class="fit-card featured">
          <div class="tag">01 &bull; Match Cut</div>
          <h3>Athletic Tailored</h3>
          <p>Streamlined through the torso and shoulders to reduce fabric drag while allowing full sprint and reach mobility.</p>
        </div>
        <div class="fit-card">
          <div class="tag">02 &bull; Everyday Cut</div>
          <h3>Standard Team Fit</h3>
          <p>Balanced room across chest, waist, and sleeve for warm-ups, travel, coaching staff, and campus wear.</p>
        </div>
        <div class="fit-card">
          <div class="tag">03 &bull; Squad Consistency</div>
          <h3>Repeat-Order Spec</h3>
          <p>Standardised grading across re-orders so new squad signings match existing club stock reliably.</p>
        </div>
      </div>

      <!-- Dynamic Size Table -->
      <div class="table-wrap">
        <table class="size-table" id="sizeTable">
          <thead>
            <tr id="tableHeadRow"></tr>
          </thead>
          <tbody id="tableBody"></tbody>
        </table>
      </div>

      <div class="table-footnote">
        <span id="categoryCaption">Showing Adult Unisex Match Shirts &amp; Jerseys (Chest &amp; Garment Length).</span>
        <span>Manufacturing grading tolerance: &plusmn;1.5 cm (&plusmn;0.6 in) on custom batch production.</span>
      </div>
    </div>
  </section>

  <!-- Section 2: How to Measure -->
  <section class="band" id="how-to-measure">
    <div class="wrap">
      <div class="sec-head">
        <div>
          <div class="eyebrow">Accurate Sizing</div>
          <h2 class="disp">HOW TO <em>MEASURE</em></h2>
        </div>
        <p class="note">Measure directly over lightweight athletic wear using a flexible tape held level—never pulled tight against the skin.</p>
      </div>

      <div class="measure-grid">
        <div class="diagram-box">
          <div class="diagram-card">
            <svg class="silhouette-svg" viewBox="0 0 180 220" fill="none" xmlns="http://www.w3.org/2000/svg" aria-label="Body measurement reference diagram">
              <circle cx="90" cy="28" r="16" stroke="#141414" stroke-width="2.5"/>
              <path d="M56 54L90 46L124 54L146 108L126 116L114 82V132L122 206H96L90 148L84 206H58L66 132V82L54 116L34 108L56 54Z" fill="#f5f5f5" stroke="#141414" stroke-width="2.5" stroke-linejoin="round"/>
              <line x1="54" y1="84" x2="126" y2="84" stroke="#750505" stroke-width="2" stroke-dasharray="4 3"/>
              <line x1="64" y1="118" x2="116" y2="118" stroke="#750505" stroke-width="2" stroke-dasharray="4 3"/>
              <line x1="90" y1="46" x2="90" y2="206" stroke="#750505" stroke-width="1.5" stroke-dasharray="2 3"/>
              <circle cx="90" cy="84" r="3.5" fill="#750505"/>
              <circle cx="90" cy="118" r="3.5" fill="#750505"/>
            </svg>
            <div>
              <div class="eyebrow nol" style="margin-bottom:8px">Reference Check</div>
              <h3 class="disp" style="font-size:26px;margin-bottom:8px">COMPARE A FAVOURITE KIT</h3>
              <p style="font-size:14.5px;color:var(--ink-2)">Lay a well-fitting shirt or shorts flat on a table, measure across the chest or waist, and compare against our chart for the closest match.</p>
            </div>
          </div>
        </div>

        <div class="measure-steps">
          <div class="step-item">
            <div class="step-num">01</div>
            <h3>Chest</h3>
            <p>Wrap the tape around the fullest part of the chest, under the arms and across the shoulder blades, keeping it horizontal.</p>
          </div>
          <div class="step-item">
            <div class="step-num">02</div>
            <h3>Waist</h3>
            <p>Measure around the natural waistline (above the hip bones and below the ribs) where shorts or tracksuit bottoms sit.</p>
          </div>
          <div class="step-item">
            <div class="step-num">03</div>
            <h3>Hips / Seat</h3>
            <p>Stand with feet together and measure around the fullest part of the seat/hips for shorts, skorts, and training pants.</p>
          </div>
          <div class="step-item">
            <div class="step-num">04</div>
            <h3>Inside Leg / Length</h3>
            <p>Measure from the crotch seam straight down to the ankle bone for full-length trousers or track bottoms.</p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Section 3: Squad & Club Sizing CTA -->
  <section class="band dark" id="club-sizing">
    <div class="wrap">
      <div class="club-grid">
        <div>
          <div class="eyebrow light">Clubs, Schools &amp; Universities</div>
          <h2 class="disp" style="font-size:clamp(36px,5vw,56px);margin-top:12px">SIZING A FULL <em>SQUAD?</em></h2>
          <p style="color:rgba(255,255,255,.78);margin-top:12px;max-width:560px">Equipping a whole club, academy, or university society takes more than guesswork. We help kit managers collect squad sizes cleanly before production begins.</p>

          <div class="club-points">
            <div class="club-point">
              <h4>Sizing Samples</h4>
              <p>Request reference garments to test fit with players before confirming your full run.</p>
            </div>
            <div class="club-point">
              <h4>Mixed Size Breakdowns</h4>
              <p>Combine XS–4XL adult and junior sizes within a single custom teamwear order.</p>
            </div>
            <div class="club-point">
              <h4>Crests &amp; Numbers</h4>
              <p>Keep badges, sponsors, and squad numbers proportioned accurately across every size.</p>
            </div>
            <div class="club-point">
              <h4>Direct UK Support</h4>
              <p>Speak directly with our team for guidance on sport-specific cuts and layering.</p>
            </div>
          </div>
        </div>

        <div class="cta-panel">
          <div class="eyebrow light nol">Custom Teamwear Desk</div>
          <h3 class="disp">NEED FIT ADVICE OR SAMPLES?</h3>
          <p>Share your sport, estimated squad size, and target delivery window—we will recommend the right cut and sizing plan.</p>
          <a href="{{ route('request-a-sample') }}" class="btn">
            Contact Well Sports
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M7 17L17 7M17 7H8M17 7v9"/></svg>
          </a>
        </div>
      </div>
    </div>
  </section>
</div>

<script>
  const CHARTS = {
    shirts: {
      caption: "Showing Adult Unisex Match Shirts & Jerseys (Chest & Garment Length).",
      columns: ["Size", "Chest", "Body Length", "Shoulder Width"],
      rows: [
        ["XS",  [86, 91],   [67, 67], [41, 41]],
        ["S",   [92, 97],   [69, 69], [43, 43]],
        ["M",   [98, 103],  [71, 71], [45, 45]],
        ["L",   [104, 109], [73, 73], [47, 47]],
        ["XL",  [110, 116], [75, 75], [49, 49]],
        ["2XL", [117, 123], [77, 77], [51, 51]],
        ["3XL", [124, 130], [79, 79], [53, 53]]
      ]
    },
    tops: {
      caption: "Showing Adult Training Tops, Mid-Layers & Jackets (Chest, Length & Sleeve).",
      columns: ["Size", "Chest", "Body Length", "Sleeve (Neck to Cuff)"],
      rows: [
        ["XS",  [88, 93],   [68, 68], [76, 76]],
        ["S",   [94, 99],   [70, 70], [78, 78]],
        ["M",   [100, 106], [72, 72], [80, 80]],
        ["L",   [107, 113], [74, 74], [82, 82]],
        ["XL",  [114, 120], [76, 76], [84, 84]],
        ["2XL", [121, 127], [78, 78], [86, 86]],
        ["3XL", [128, 135], [80, 80], [88, 88]]
      ]
    },
    bottoms: {
      caption: "Showing Adult Shorts & Track Bottoms (Relaxed Waist, Hip & Inseam).",
      columns: ["Size", "Waist", "Hip / Seat", "Inseam"],
      rows: [
        ["XS",  [71, 76],   [89, 94],   [76, 76]],
        ["S",   [77, 82],   [95, 100],  [77, 77]],
        ["M",   [83, 88],   [101, 106], [78, 78]],
        ["L",   [89, 95],   [107, 113], [79, 79]],
        ["XL",  [96, 102],  [114, 120], [80, 80]],
        ["2XL", [103, 110], [121, 127], [80, 80]],
        ["3XL", [111, 118], [128, 134], [81, 81]]
      ]
    },
    junior: {
      caption: "Showing Youth & Junior Teamwear by Age & Approximate Height.",
      columns: ["Junior Size", "Approx. Height", "Chest", "Waist"],
      rows: [
        ["Y5–6",   [110, 116], [58, 61], [54, 56]],
        ["Y7–8",   [122, 128], [62, 66], [57, 59]],
        ["Y9–10",  [134, 140], [67, 71], [60, 63]],
        ["Y11–12", [146, 152], [72, 77], [64, 67]],
        ["YJ / 13+",[158, 164],[78, 84], [68, 71]]
      ]
    }
  };

  let activeCategory = "shirts";
  let activeUnit = "cm";

  function fmtVal(cmPair) {
    const toUnit = (v) => activeUnit === "cm" ? `${v}` : `${(v / 2.54).toFixed(1)}`;
    const suffix = activeUnit === "cm" ? " cm" : " in";
    if (cmPair[0] === cmPair[1]) return toUnit(cmPair[0]) + suffix;
    return `${toUnit(cmPair[0])}–${toUnit(cmPair[1])}${suffix}`;
  }

  function renderTable() {
    const data = CHARTS[activeCategory];
    const headRow = document.getElementById("tableHeadRow");
    const tbody = document.getElementById("tableBody");
    const caption = document.getElementById("categoryCaption");

    headRow.innerHTML = data.columns.map(col => `<th>${col}</th>`).join("");
    tbody.innerHTML = data.rows.map(row => {
      const [label, ...vals] = row;
      return `<tr><td>${label}</td>${vals.map(v => `<td>${fmtVal(v)}</td>`).join("")}</tr>`;
    }).join("");
    caption.textContent = `${data.caption} Units: ${activeUnit.toUpperCase()}.`;
  }

  document.querySelectorAll(".size-guide-page .tab-btn").forEach(btn => {
    btn.addEventListener("click", () => {
      document.querySelectorAll(".size-guide-page .tab-btn").forEach(b => b.classList.remove("active"));
      btn.classList.add("active");
      activeCategory = btn.dataset.category;
      renderTable();
    });
  });

  document.querySelectorAll(".size-guide-page .unit-btn").forEach(btn => {
    btn.addEventListener("click", () => {
      document.querySelectorAll(".size-guide-page .unit-btn").forEach(b => b.classList.remove("active"));
      btn.classList.add("active");
      activeUnit = btn.dataset.unit;
      renderTable();
    });
  });

  renderTable();
</script>
@endsection
