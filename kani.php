<!doctype html>
<html lang="ja">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="theme-color" content="#f6f5f0">
  <meta name="description" content="描かれていない三角形が見えてくる、カニッツァ錯視を体験できます。">
  <title>まるの見えかた — カニッツァ錯視</title>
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
      min-height: 300px;
      margin-top: 17px;
      place-items: center;
      overflow: hidden;
      border-radius: 12px;
      background: #f7f6ef;
    }
    .diagram svg { width: min(100%, 560px); height: auto; }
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
      .diagram { min-height: 225px; }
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
        <a href="jastrow.php">ジャストロー錯視</a>
        <a href="kani.php" aria-current="page">カニッツァ錯視</a>
      </nav>
    </header>

    <main>
      <p class="eyebrow">VISUAL PERCEPTION / 03</p>
      <h1>描かれていないのに、<br><span>三角形が見えてくる。</span></h1>
      <p class="intro">3つの欠けた円を眺めてみてください。そこにはないはずの白い三角形の輪郭が、浮かび上がって見えませんか。</p>

      <section class="experiment" aria-labelledby="experiment-label">
        <div class="panel-heading">
          <span class="experiment-label" id="experiment-label">切れ込みの広さを変えてみる</span>
          <span class="status" id="angle-status" aria-live="polite">輪郭の手がかり</span>
        </div>
        <div class="diagram">
          <svg id="kanizsa-diagram" viewBox="0 0 420 340" role="img" aria-label="内側を向いた3つの欠けた円。中央に白い三角形が見える錯視">
            <path id="triangle-outline" d="M 151 105 L 269 105 L 210 206 Z" fill="none" stroke="#e98770" stroke-width="3" stroke-dasharray="8 7" visibility="hidden"/>
          </svg>
        </div>
        <div class="range-control">
          <div class="range-heading">
            <label for="aperture-range">円の切れ込みの広さ</label>
            <output class="range-value" id="aperture-value" for="aperture-range">56°</output>
          </div>
          <input id="aperture-range" type="range" min="20" max="80" value="56" aria-describedby="range-help">
          <div class="range-ends" id="range-help">
            <span>狭い</span>
            <span>広い</span>
          </div>
        </div>
        <label class="check-row" for="show-triangle">
          <input id="show-triangle" type="checkbox">
          想像される三角形の輪郭を点線で表示
        </label>
      </section>

      <aside class="note">
        <span class="note-icon" aria-hidden="true">✳</span>
        <div>
          <h2>カニッツァ錯視って？</h2>
          <p>円の切れ込みが作る手がかりから、脳が存在しない輪郭を補い、白い三角形があるように知覚する錯視です。この図には三角形の辺は描かれていませんが、点線を表示すると想像された輪郭を確かめられます。</p>
        </div>
      </aside>
    </main>

    <footer class="footer">
      <span>三角形の辺そのものは描かれていません。</span>
      <span>見えかたには個人差があります</span>
    </footer>
  </div>

  <script>
    (() => {
      const svg = document.getElementById("kanizsa-diagram");
      const apertureRange = document.getElementById("aperture-range");
      const apertureValue = document.getElementById("aperture-value");
      const angleStatus = document.getElementById("angle-status");
      const showTriangle = document.getElementById("show-triangle");
      const triangleOutline = document.getElementById("triangle-outline");
      const background = "#f7f6ef";
      const foreground = "#466b50";
      const radius = 48;
      const pacmen = [
        { x: 110, y: 82, direction: 30 },
        { x: 310, y: 82, direction: 150 },
        { x: 210, y: 252, direction: -90 }
      ];

      function makeWedgePath({ x, y, direction }, halfAngle) {
        const start = (direction - halfAngle) * Math.PI / 180;
        const end = (direction + halfAngle) * Math.PI / 180;
        const startX = x + radius * Math.cos(start);
        const startY = y + radius * Math.sin(start);
        const endX = x + radius * Math.cos(end);
        const endY = y + radius * Math.sin(end);
        return `M ${x} ${y} L ${startX} ${startY} A ${radius} ${radius} 0 0 1 ${endX} ${endY} Z`;
      }

      function updateDiagram() {
        const aperture = Number(apertureRange.value);
        const halfAngle = aperture / 2;
        svg.querySelectorAll(".pacman").forEach((group) => group.remove());

        pacmen.forEach((pacman) => {
          const group = document.createElementNS("http://www.w3.org/2000/svg", "g");
          group.setAttribute("class", "pacman");

          const disk = document.createElementNS("http://www.w3.org/2000/svg", "circle");
          disk.setAttribute("cx", String(pacman.x));
          disk.setAttribute("cy", String(pacman.y));
          disk.setAttribute("r", String(radius));
          disk.setAttribute("fill", foreground);
          group.appendChild(disk);

          const wedge = document.createElementNS("http://www.w3.org/2000/svg", "path");
          wedge.setAttribute("d", makeWedgePath(pacman, halfAngle));
          wedge.setAttribute("fill", background);
          group.appendChild(wedge);

          svg.appendChild(group);
        });

        svg.appendChild(triangleOutline);
        apertureValue.textContent = `${aperture}°`;
        angleStatus.textContent = aperture < 40 ? "切れ込みが狭い" : aperture > 64 ? "切れ込みが広い" : "輪郭の手がかり";
      }

      apertureRange.addEventListener("input", updateDiagram);
      showTriangle.addEventListener("change", () => {
        triangleOutline.setAttribute("visibility", showTriangle.checked ? "visible" : "hidden");
      });
      updateDiagram();
    })();
  </script>
</body>
</html>