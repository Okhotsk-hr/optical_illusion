<!doctype html>
<html lang="ja">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="theme-color" content="#f6f5f0">
  <meta name="description" content="同じ形なのに大きさが違って見える、ジャストロー錯視をスライダーで体験できます。">
  <title>まるの見えかた — ジャストロー錯視</title>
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

    a { color: inherit; }
    .page { width: min(100% - 40px, 960px); margin: 0 auto; padding: 28px 0 36px; }
    .topbar, .brand, .page-nav, .panel-heading, .footer {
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
      max-width: 540px;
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
    .status { color: var(--muted); font-size: 12px; }
    .diagram {
      display: grid;
      min-height: 276px;
      margin-top: 17px;
      place-items: center;
      overflow: hidden;
      border-radius: 12px;
      background: radial-gradient(circle at center, rgba(247, 246, 239, .48), rgba(247, 246, 239, .9));
    }
    .diagram svg { width: min(100%, 620px); height: auto; overflow: visible; }
    .range-control { margin: 23px 4px 0; }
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
    input[type="range"]:focus-visible, input[type="checkbox"]:focus-visible {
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
    .check-row {
      display: flex;
      align-items: center;
      gap: 8px;
      margin-top: 18px;
      color: #666b63;
      font-size: 12px;
      cursor: pointer;
    }
    .check-row input { accent-color: var(--green); }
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
    .footer { margin-top: 25px; color: #92958e; font-size: 11px; }
    .footer span:last-child { text-align: right; }

    @media (max-width: 620px) {
      .page { width: min(100% - 28px, 480px); padding-top: 19px; }
      .page-nav { gap: 10px; }
      .page-nav a { font-size: 11px; }
      .topbar { align-items: flex-start; flex-direction: column; gap: 14px; }
      main { padding-top: 42px; }
      .intro { font-size: 14px; }
      .experiment { margin-top: 25px; padding: 16px 13px; border-radius: 17px; }
      .diagram { min-height: 205px; }
      .diagram svg { width: 100%; }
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
        <a href="index.php">エビングハウス錯視</a>
        <a href="jastrow.php" aria-current="page">ジャストロー錯視</a>
        <a href="kani.php">カニッツァ錯視</a>
      </nav>
    </header>

    <main>
      <p class="eyebrow">VISUAL PERCEPTION / 02</p>
      <h1>同じ形なのに、<br><span>長さが違って見える。</span></h1>
      <p class="intro">上下に並んだ2つのカーブ。下の図形を横に動かして、見えかたの変化を体験してみましょう。</p>

      <section class="experiment" aria-labelledby="experiment-label">
        <div class="panel-heading">
          <span class="experiment-label" id="experiment-label">下の図形を左右に動かしてみる</span>
          <span class="status" id="position-status" aria-live="polite">右に移動</span>
        </div>
        <div class="diagram">
          <svg viewBox="0 0 420 260" role="img" aria-label="上下に並んだ同じカーブの図形">
            <defs>
              <path id="jastrow-shape" d="M 56 74 C 124 48, 246 48, 344 74 C 293 95, 155 100, 56 74 Z"/>
            </defs>
            <use href="#jastrow-shape" fill="#7898b7" stroke="#607f9d" stroke-width="1.5"/>
            <use id="reference-outline" href="#jastrow-shape" transform="translate(0 92)" fill="none" stroke="#a8aaa2" stroke-width="1.5" stroke-dasharray="5 5" visibility="hidden"/>
            <use id="lower-shape" href="#jastrow-shape" transform="translate(36 92)" fill="#e98770" stroke="#d56f58" stroke-width="1.5"/>
          </svg>
        </div>
        <div class="range-control">
          <div class="range-heading">
            <label for="position-range">下の図形の位置</label>
            <output class="range-value" id="position-value" for="position-range">右へ移動</output>
          </div>
          <input id="position-range" type="range" min="0" max="48" value="36" aria-describedby="range-help">
          <div class="range-ends" id="range-help">
            <span>上下をそろえる</span>
            <span>右へずらす</span>
          </div>
        </div>
        <label class="check-row" for="show-outline">
          <input id="show-outline" type="checkbox">
          基準位置の輪郭を点線で表示
        </label>
        <p class="same-size-note">上下の図形は、形も大きさも同じものです。</p>
      </section>

      <aside class="note">
        <span class="note-icon" aria-hidden="true">✳</span>
        <div>
          <h2>ジャストロー錯視って？</h2>
          <p>同じ長さ・形の曲線を上下に並べると、位置関係によって一方が長く見える錯視です。図形を横にずらすと、隣り合う輪郭の比較のされかたが変わり、見えかたも変化します。</p>
        </div>
      </aside>
    </main>

    <footer class="footer">
      <span>スライダーで位置を変えて比べてみましょう。</span>
      <span>見えかたには個人差があります</span>
    </footer>
  </div>

  <script>
    (() => {
      const positionRange = document.getElementById("position-range");
      const positionValue = document.getElementById("position-value");
      const positionStatus = document.getElementById("position-status");
      const lowerShape = document.getElementById("lower-shape");
      const showOutline = document.getElementById("show-outline");
      const referenceOutline = document.getElementById("reference-outline");

      function updatePosition() {
        const offset = Number(positionRange.value);
        lowerShape.setAttribute("transform", `translate(${offset} 92)`);
        positionValue.textContent = offset === 0 ? "上下がそろった状態" : `${offset}px 右へ`;
        positionStatus.textContent = offset === 0 ? "位置をそろえています" : "右に移動";
      }

      positionRange.addEventListener("input", updatePosition);
      showOutline.addEventListener("change", () => {
        referenceOutline.setAttribute("visibility", showOutline.checked ? "visible" : "hidden");
      });
      updatePosition();
    })();
  </script>
</body>
</html>