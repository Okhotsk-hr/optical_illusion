<!doctype html>
<html lang="ja">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="theme-color" content="#f6f5f0">
  <meta name="description" content="同じ大きさの円が、まわりの円によって違って見える。エビングハウス錯視を体験しよう。">
  <title>まるの見えかた — エビングハウス錯視</title>
  <style>
    :root {
      color-scheme: light;
      --ink: #242824;
      --muted: #777b73;
      --paper: #f6f5f0;
      --line: #e8e6dc;
      --green: #466b50;
      --green-dark: #34523d;
      font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", "Hiragino Kaku Gothic ProN", "Noto Sans JP", sans-serif;
      font-synthesis: none;
      text-rendering: optimizeLegibility;
    }

    * { box-sizing: border-box; }

    body {
      min-width: 320px;
      min-height: 100vh;
      margin: 0;
      color: var(--ink);
      background:
        radial-gradient(ellipse at 10% 12%, rgba(242, 198, 109, .13), transparent 28rem),
        radial-gradient(ellipse at 92% 70%, rgba(120, 152, 183, .12), transparent 30rem),
        var(--paper);
    }

    button { font: inherit; }

    .page {
      width: min(100% - 40px, 960px);
      margin: 0 auto;
      padding: 28px 0 36px;
    }

    .topbar, .brand, .panel-heading, .footer {
      display: flex;
      align-items: center;
      justify-content: space-between;
    }

    .brand { justify-content: flex-start; gap: 10px; }
    .brand-mark { width: 30px; height: 30px; }
    .brand-name { font-size: 13px; font-weight: 750; letter-spacing: .06em; }
    .page-nav { gap: 18px; }
    .page-nav a { color: #70756d; font-size: 12px; text-decoration: none; }
    .page-nav a:hover, .page-nav a[aria-current="page"] { color: var(--green-dark); }

    main { padding-top: 55px; }
    .eyebrow {
      display: flex;
      align-items: center;
      gap: 8px;
      margin: 0 0 14px;
      color: var(--green);
      font-size: 12px;
      font-weight: 750;
      letter-spacing: .1em;
    }
    .eyebrow::before { width: 20px; height: 1px; background: currentColor; content: ""; }
    h1 {
      margin: 0;
      font-size: clamp(32px, 6vw, 52px);
      font-weight: 750;
      letter-spacing: -.055em;
      line-height: 1.16;
    }
    h1 span { color: var(--green); }
    .intro {
      max-width: 520px;
      margin: 18px 0 0;
      color: #666b63;
      font-size: 15px;
      line-height: 1.9;
    }

    .experiment {
      margin-top: 35px;
      padding: 24px;
      border: 1px solid rgba(232, 230, 220, .9);
      border-radius: 20px;
      background: rgba(255, 254, 250, .88);
      box-shadow: 0 14px 40px rgba(49, 53, 44, .055);
    }
    .panel-heading { gap: 12px; }
    .experiment-label { font-size: 13px; font-weight: 750; }
    .range-status { color: var(--muted); font-size: 12px; }

    .comparisons {
      display: grid;
      grid-template-columns: repeat(2, minmax(0, 1fr));
      gap: 14px;
      margin-top: 18px;
    }
    .comparison {
      min-width: 0;
      padding: 9px;
      border: 1px solid var(--line);
      border-radius: 15px;
      background: #fff;
    }
    .diagram {
      display: grid;
      min-height: 208px;
      place-items: center;
      overflow: hidden;
      border-radius: 10px;
      background:
        radial-gradient(circle at center, rgba(247, 246, 239, .48), rgba(247, 246, 239, .9));
    }
    .diagram svg { width: min(100%, 300px); height: 208px; overflow: visible; }
    .choice-caption {
      display: block;
      padding: 10px 0 5px;
      color: #51564e;
      font-size: 13px;
      font-weight: 700;
      text-align: center;
    }
    .range-control {
      margin-top: 23px;
      padding: 0 4px;
    }
    .range-heading {
      display: flex;
      align-items: baseline;
      justify-content: space-between;
      gap: 12px;
      margin-bottom: 12px;
    }
    .range-heading label { font-size: 13px; font-weight: 700; }
    .range-value { color: var(--muted); font-size: 12px; }
    input[type="range"] {
      display: block;
      width: 100%;
      height: 24px;
      margin: 0;
      accent-color: var(--green);
      cursor: pointer;
    }
    input[type="range"]:focus-visible {
      outline: 3px solid rgba(70, 107, 80, .3);
      outline-offset: 4px;
      border-radius: 4px;
    }
    .range-ends {
      display: flex;
      justify-content: space-between;
      margin-top: 5px;
      color: var(--muted);
      font-size: 11px;
    }
    .same-size-note {
      margin: 17px 0 0;
      color: var(--muted);
      font-size: 12px;
      line-height: 1.7;
      text-align: center;
    }

    .note {
      display: flex;
      align-items: flex-start;
      gap: 13px;
      margin-top: 17px;
      padding: 18px 20px;
      border: 1px solid rgba(232, 230, 220, .75);
      border-radius: 15px;
      background: rgba(255, 254, 250, .62);
    }
    .note-icon { flex: 0 0 auto; font-size: 18px; line-height: 1.5; }
    .note h2 { margin: 1px 0 5px; font-size: 13px; }
    .note p { margin: 0; color: #72766e; font-size: 12px; line-height: 1.75; }
    .footer {
      margin-top: 25px;
      color: #92958e;
      font-size: 11px;
    }
    .footer span:last-child { text-align: right; }
    @media (max-width: 620px) {
      .page { width: min(100% - 28px, 480px); padding-top: 19px; }
      .page-nav { gap: 10px; }
      .page-nav a { font-size: 11px; }
      .topbar { align-items: flex-start; flex-direction: column; gap: 14px; }
      main { padding-top: 42px; }
      .intro { font-size: 14px; }
      .experiment { margin-top: 25px; padding: 16px 13px; border-radius: 17px; }
      .comparisons { gap: 8px; margin-top: 14px; }
      .comparison { padding: 6px; border-radius: 12px; }
      .diagram { min-height: 168px; }
      .diagram svg { height: 168px; }
      .choice-caption { font-size: 12px; }
      .note { padding: 15px; }
      .footer { gap: 10px; font-size: 10px; }
    }

    @media (prefers-reduced-motion: reduce) {
      *, *::before, *::after { scroll-behavior: auto !important; transition-duration: .01ms !important; }
    }
  </style>
</head>
<body>
  <div class="page">
    <header class="topbar">
      <a class="brand" href="index.php" aria-label="まるの見えかた トップ">
        <svg class="brand-mark" viewBox="0 0 32 32" aria-hidden="true">
          <circle cx="16" cy="16" r="7" fill="#466b50"/>
          <circle cx="16" cy="4" r="2" fill="#e98770"/>
          <circle cx="27" cy="11" r="2" fill="#f2c66d"/>
          <circle cx="25" cy="24" r="2" fill="#7898b7"/>
          <circle cx="7" cy="24" r="2" fill="#e98770"/>
          <circle cx="5" cy="11" r="2" fill="#f2c66d"/>
        </svg>
        <span class="brand-name">まるの見えかた</span>
      </a>
      <nav class="page-nav" aria-label="錯視ページ">
        <a href="index.php" aria-current="page">エビングハウス錯視</a>
        <a href="jastrow.php">ジャストロー錯視</a>
        <a href="kani.php">カニッツァ錯視</a>
      </nav>
    </header>

    <main>
      <p class="eyebrow">VISUAL PERCEPTION / 01</p>
      <h1>まわりを変えて、<br><span>見えかたを比べよう。</span></h1>
      <p class="intro">中央の丸は、いつも同じ大きさ。<br>まわりの丸を動かして、見えかたの変化を体験してみましょう。</p>

      <section class="experiment" aria-labelledby="experiment-label">
        <div class="panel-heading">
          <span class="experiment-label" id="experiment-label">周囲の円の差を動かしてみる</span>
          <span class="range-status" id="range-status" aria-live="polite">差が大きい</span>
        </div>
        <div class="comparisons" aria-label="周囲の円の大きさが異なる2つの図">
          <div class="comparison">
            <div class="diagram" id="small-surround-diagram" aria-hidden="true"></div>
            <span class="choice-caption" id="small-caption">小さな円に囲まれた中央</span>
          </div>
          <div class="comparison">
            <div class="diagram" id="large-surround-diagram" aria-hidden="true"></div>
            <span class="choice-caption" id="large-caption">大きな円に囲まれた中央</span>
          </div>
        </div>
        <div class="range-control">
          <div class="range-heading">
            <label for="contrast-range">周囲の円の差</label>
            <output class="range-value" id="range-value" for="contrast-range">最大</output>
          </div>
          <input id="contrast-range" type="range" min="0" max="100" value="100" aria-describedby="range-help">
          <div class="range-ends" id="range-help">
            <span>差が小さい</span>
            <span>差が大きい</span>
          </div>
        </div>
        <p class="same-size-note">中央の円は左右とも同じ直径です。スライダーを動かして見比べてください。</p>
      </section>

      <aside class="note">
        <span class="note-icon" aria-hidden="true">✳</span>
        <div>
          <h2>エビングハウス錯視って？</h2>
          <p>まわりの円の大きさによって、中央の円が実際より大きく、または小さく見える錯視です。まわりの円が小さいと中央は大きく、大きいと小さく感じやすくなります。</p>
        </div>
      </aside>
    </main>

    <footer class="footer">
      <span>中央の円の大きさは、毎回どちらも同じ。</span>
      <span>見えかたには個人差があります</span>
    </footer>
  </div>

  <script>
    (() => {
      const range = document.getElementById("contrast-range");
      const rangeValue = document.getElementById("range-value");
      const rangeStatus = document.getElementById("range-status");
      const smallDiagram = document.getElementById("small-surround-diagram");
      const largeDiagram = document.getElementById("large-surround-diagram");
      const smallCaption = document.getElementById("small-caption");
      const largeCaption = document.getElementById("large-caption");
      const centerRadius = 27;
      const surroundCount = 6;
      const surroundColors = ["#e98770", "#f2c66d", "#7898b7", "#d8a6a0", "#a9b992", "#e7b77d"];

      function makeDiagram(surroundRadius, side) {
        const svg = document.createElementNS("http://www.w3.org/2000/svg", "svg");
        svg.setAttribute("viewBox", "0 0 260 200");
        svg.setAttribute("role", "presentation");
        const centerX = 130;
        const centerY = 100;
        const orbit = 48 + surroundRadius * 1.15;

        for (let i = 0; i < surroundCount; i += 1) {
          const angle = (Math.PI * 2 * i / surroundCount) + (side === "right" ? 0.16 : 0);
          const circle = document.createElementNS("http://www.w3.org/2000/svg", "circle");
          circle.setAttribute("cx", String(centerX + Math.cos(angle) * orbit));
          circle.setAttribute("cy", String(centerY + Math.sin(angle) * orbit));
          circle.setAttribute("r", String(surroundRadius));
          circle.setAttribute("fill", surroundColors[i]);
          svg.appendChild(circle);
        }

        const center = document.createElementNS("http://www.w3.org/2000/svg", "circle");
        center.setAttribute("cx", String(centerX));
        center.setAttribute("cy", String(centerY));
        center.setAttribute("r", String(centerRadius));
        center.setAttribute("fill", "#466b50");
        svg.appendChild(center);
        return svg;
      }

      function updateComparison() {
        const difference = Number(range.value) / 100;
        const smallRadius = 15.5 - (difference * 6.5);
        const largeRadius = 15.5 + (difference * 6.5);
        smallDiagram.replaceChildren(makeDiagram(smallRadius, "left"));
        largeDiagram.replaceChildren(makeDiagram(largeRadius, "right"));

        const status = difference === 0 ? "差なし" : difference < 0.35 ? "差が小さい" : difference < 0.7 ? "差が中くらい" : "差が大きい";
        const value = difference === 0 ? "なし" : difference === 1 ? "最大" : `${Math.round(difference * 100)}%`;
        rangeValue.textContent = value;
        rangeStatus.textContent = status;
        smallCaption.textContent = difference === 0
          ? "同じ大きさの円に囲まれた中央"
          : "小さな円に囲まれた中央";
        largeCaption.textContent = difference === 0
          ? "同じ大きさの円に囲まれた中央"
          : "大きな円に囲まれた中央";
      }

      range.addEventListener("input", updateComparison);
      updateComparison();
    })();
  </script>
</body>
</html>