<?php
require __DIR__ . '/auth.php';
require __DIR__ . '/config.php';

// Load polygons from DB
$items = $pdo->query(
    "SELECT id, name, category, description, sides, color_r, color_g, color_b
     FROM library_items ORDER BY id ASC"
)->fetchAll();

header('Content-Type: text/html; charset=utf-8');
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover" />
  <meta name="robots" content="noindex,nofollow,noarchive">
  <title>Galaxy Library — Landing</title>
  <style>
    * { margin: 0; padding: 0; box-sizing: border-box; }
    html, body { width: 100%; height: 100%; overflow: hidden; background: #020204; font-family: system-ui, -apple-system, sans-serif; color: #fff; }

    :root {
      --gold-bright: #FFF6C9;
      --gold-light:  #FFE27A;
      --gold-main:   #F5C542;
      --gold-mid:    #D4A017;
      --gold-deep:   #A67C0A;
      --ease: cubic-bezier(.22,1,.36,1);
    }

    canvas.layer { position: fixed; inset: 0; width: 100%; height: 100%; display: block; }
    #space-canvas   { z-index: 0; }
    #star-canvas    { z-index: 1; pointer-events: none; }
    #matrix-canvas  { z-index: 2; pointer-events: none; opacity: .09; -webkit-mask-image: radial-gradient(ellipse at center, transparent 25%, #000 85%); mask-image: radial-gradient(ellipse at center, transparent 25%, #000 85%); }
    #polygon-canvas { z-index: 3; touch-action: none; }
    .vignette { position: fixed; inset: 0; z-index: 4; pointer-events: none; background: radial-gradient(ellipse at center, transparent 55%, rgba(0,0,0,.7) 100%); }

    /* ===================== LOGO SA GITNA ===================== */
    .company-logo {
      position: fixed; top: 50%; left: 50%; z-index: 5;
      transform: translate(-50%, -50%);
      display: block; text-decoration: none; cursor: pointer; user-select: none; outline: none;
      transition: transform .5s var(--ease), opacity .35s, visibility .35s;
      animation: logoIn 1.4s var(--ease) both;
    }
    .company-logo:hover  { transform: translate(-50%, -50%) scale(1.06); }
    .company-logo:active { transform: translate(-50%, -50%) scale(.98); }
    @keyframes logoIn { from { opacity: 0; scale: .8; filter: blur(14px); } to { opacity: 1; scale: 1; filter: blur(0); } }
    #logo-canvas { position: relative; display: block; width: min(420px, 88vw); height: auto; border-radius: 100px; background: transparent; }

    /* liwanag at mga orbit sa likod ng logo */
    .halo { position: absolute; left: 50%; top: 50%; pointer-events: none; translate: -50% -50%; border-radius: 50%; }
    .halo--glow { width: 135%; aspect-ratio: 2 / 1; background: radial-gradient(closest-side, rgba(0,0,0,.6), rgba(245,197,66,.12) 55%, transparent); animation: breathe 6s ease-in-out infinite; }
    .halo--ring { width: 128%; aspect-ratio: 1; border: 1px solid rgba(245,197,66,.16); transform: rotateX(74deg) rotate(0deg); animation: ring 18s linear infinite; }
    .halo--ring::after { content: ''; position: absolute; left: 50%; top: -5px; width: 10px; height: 10px; border-radius: 50%; background: var(--gold-bright); box-shadow: 0 0 18px 5px rgba(245,197,66,.7); }
    .halo--ring2 { width: 156%; animation-duration: 30s; animation-direction: reverse; opacity: .6; }
    @keyframes breathe { 50% { opacity: .65; scale: 1.08; } }
    @keyframes ring { to { transform: rotateX(74deg) rotate(360deg); } }
    .company-logo:focus-visible .halo--glow { outline: 2px solid var(--gold-light); }

    .hint {
      position: fixed; left: 50%; bottom: calc(1.4rem + env(safe-area-inset-bottom)); translate: -50% 0; z-index: 5;
      width: max-content; max-width: 92vw; text-align: center; pointer-events: none;
      padding: .65rem 1.2rem; border-radius: 999px;
      font-size: .68rem; letter-spacing: .2em; text-transform: uppercase; line-height: 1.6; color: rgba(255,240,200,.75);
      background: rgba(12,9,4,.5); border: 1px solid rgba(245,197,66,.2);
      -webkit-backdrop-filter: blur(10px); backdrop-filter: blur(10px);
      animation: hintIn 1s var(--ease) .9s both;
    }
    @keyframes hintIn { from { opacity: 0; translate: -50% 20px; } }

    .modal-open .company-logo, .modal-open .hint { opacity: 0; visibility: hidden; pointer-events: none; }

    /* transition papunta sa portfolio */
    .flash { position: fixed; inset: 0; z-index: 30; pointer-events: none; opacity: 0; background: radial-gradient(circle, #fff6c9, #d4a017 30%, #050402 70%); transition: opacity .45s ease-in .35s; }
    .warping .flash { opacity: 1; }
    .warping .company-logo { opacity: 0; transform: translate(-50%, -50%) scale(3); transition: transform .8s ease-in, opacity .7s ease-in; animation: none; }
    .warping .hint { opacity: 0; }

    /* ===================== MODAL ===================== */
    .modal-backdrop {
      position: fixed; inset: 0; z-index: 10; padding: 1rem;
      display: flex; align-items: center; justify-content: center;
      background: rgba(2,2,4,.6); -webkit-backdrop-filter: blur(10px); backdrop-filter: blur(10px);
      opacity: 0; visibility: hidden; transition: opacity .35s, visibility .35s;
    }
    .modal-backdrop.active { opacity: 1; visibility: visible; }
    .modal-card {
      position: relative; width: min(100%, 460px); max-height: 92vh; max-height: 92dvh; overflow-y: auto;
      padding: 2.2rem 2rem 1.6rem; text-align: center; border-radius: 26px;
      background: linear-gradient(165deg, rgba(36,27,9,.9), rgba(8,7,5,.96) 55%);
      border: 1px solid rgba(245,197,66,.3);
      box-shadow: 0 40px 90px rgba(0,0,0,.7), 0 0 60px rgba(212,160,23,.18), inset 0 1px 0 rgba(255,255,255,.08);
      transform: translateY(40px) scale(.94); transition: transform .55s var(--ease);
    }
    .modal-backdrop.active .modal-card { transform: none; }
    .modal-icon { width: 76px; height: 76px; margin: 0 auto 1.1rem; display: flex; align-items: center; justify-content: center; border-radius: 50%; border: 1px solid rgba(245,197,66,.35); background: radial-gradient(circle, rgba(245,197,66,.25), transparent 70%); }
    .modal-icon svg { width: 40px; height: 40px; stroke: var(--gold-light); fill: rgba(245,197,66,.18); stroke-width: 1.3; animation: spin 14s linear infinite; }
    @keyframes spin { to { rotate: 360deg; } }
    .modal-title    { font-size: 1.55rem; font-weight: 800; color: var(--gold-bright); margin-bottom: .4rem; overflow-wrap: anywhere; }
    .modal-subtitle { font-size: .7rem; letter-spacing: .3em; text-transform: uppercase; color: var(--gold-main); margin-bottom: 1rem; }
    .modal-desc     { font-size: .93rem; line-height: 1.65; color: rgba(255,240,200,.75); margin-bottom: 1.2rem; }

    .form-label { display: block; text-align: left; font-size: .66rem; letter-spacing: .22em; text-transform: uppercase; color: rgba(245,197,66,.85); margin: .75rem 0 .35rem; }
    .form-input, .form-textarea { width: 100%; padding: .8rem 1rem; font-family: inherit; font-size: 1rem; color: var(--gold-bright); background: rgba(255,255,255,.04); border: 1px solid rgba(245,197,66,.25); border-radius: 13px; outline: none; transition: border-color .25s, box-shadow .25s, background .25s; }
    .form-input:focus, .form-textarea:focus { border-color: var(--gold-light); background: rgba(245,197,66,.07); box-shadow: 0 0 0 4px rgba(245,197,66,.14); }
    .form-textarea { min-height: 90px; resize: vertical; }
    .modal-actions { display: flex; gap: .7rem; margin-top: 1.3rem; }
    .modal-close, .modal-send { flex: 1; padding: .85rem 1rem; border-radius: 999px; font-family: inherit; font-size: .76rem; font-weight: 700; letter-spacing: .18em; text-transform: uppercase; cursor: pointer; transition: transform .3s var(--ease), box-shadow .3s, background .3s; }
    .modal-close { background: rgba(245,197,66,.07); border: 1px solid rgba(245,197,66,.35); color: var(--gold-bright); }
    .modal-send  { flex: 1.5; border: 0; color: #1a1204; background: linear-gradient(100deg, var(--gold-light), var(--gold-main), var(--gold-mid)); }
    .modal-close:hover, .modal-send:hover { transform: translateY(-2px); box-shadow: 0 8px 24px rgba(245,197,66,.28); }
    .modal-send:disabled { opacity: .5; cursor: not-allowed; transform: none; box-shadow: none; }
    button:focus-visible { outline: 2px solid var(--gold-bright); outline-offset: 3px; }
    .form-status { margin-top: .8rem; font-size: .82rem; min-height: 1.1em; }
    .form-status.ok  { color: #9bffb0; }
    .form-status.err { color: #ff9b9b; }

    @media (max-width: 640px) {
      .modal-backdrop { align-items: flex-end; padding: 0; }
      .modal-card { width: 100%; border-radius: 26px 26px 0 0; padding: 1.6rem 1.3rem calc(1.4rem + env(safe-area-inset-bottom)); transform: translateY(100%); }
      .modal-icon { display: none; }
      .hint { font-size: .6rem; letter-spacing: .14em; }
    }
    @media (prefers-reduced-motion: reduce) {
      *, *::before, *::after { animation: none !important; transition: none !important; }
      #matrix-canvas { display: none; }
    }
  </style>
</head>
<body>

  <canvas class="layer" id="space-canvas"></canvas>
  <canvas class="layer" id="star-canvas"></canvas>
  <canvas class="layer" id="matrix-canvas"></canvas>
  <canvas class="layer" id="polygon-canvas"></canvas>
  <div class="vignette"></div>

  <a class="company-logo" href="portfolio.php" title="Visit our company portfolio" aria-label="Good Source Key — View Portfolio">
    <span class="halo halo--glow"></span>
    <span class="halo halo--ring"></span>
    <span class="halo halo--ring halo--ring2"></span>
    <canvas id="logo-canvas" width="420" height="200"></canvas>
  </a>

  <div class="hint">Tap a crystal to inquire · Tap the logo for our portfolio</div>
  <div class="flash"></div>

  <div class="modal-backdrop" id="modalBackdrop">
    <div class="modal-card" id="modalCard" role="dialog" aria-modal="true" aria-labelledby="modalTitle">
      <div class="modal-icon"><svg viewBox="0 0 24 24"><polygon id="modalShape" points="12 2 22 8.5 18 21 6 21 2 8.5" /></svg></div>
      <div class="modal-title"    id="modalTitle">Library Name</div>
      <div class="modal-subtitle" id="modalSubtitle">Category</div>
      <div class="modal-desc"     id="modalDesc">Description here.</div>

      <form id="contactForm" autocomplete="off">
        <input type="hidden" id="itemId" name="item_id" value="" />
        <label class="form-label" for="email">Email</label>
        <input class="form-input" type="email" id="email" name="email" placeholder="you@example.com" required />
        <label class="form-label" for="name">Name (optional)</label>
        <input class="form-input" type="text" id="name" name="name" placeholder="Your name" maxlength="120" />
        <label class="form-label" for="message">Message</label>
        <textarea class="form-textarea" id="message" name="message" placeholder="Write your message..." required></textarea>
        <div class="modal-actions">
          <button type="button" class="modal-close" id="modalClose">Close</button>
          <button type="submit" class="modal-send" id="modalSend">Send</button>
        </div>
        <div class="form-status" id="formStatus" aria-live="polite"></div>
      </form>
    </div>
  </div>

  <script>
    // Library data from PHP/MySQL
    const libraryData = <?= json_encode($items, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP) ?: '[]' ?>;

    (() => {
      const still = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
      const $ = id => document.getElementById(id);
      const rand = (a, b) => Math.random() * (b - a) + a;
      const clamp = (v, a, b) => Math.max(a, Math.min(b, v));

      const space = $('space-canvas'), sctx = space.getContext('2d');
      const starC = $('star-canvas'), stx = starC.getContext('2d');
      const matC = $('matrix-canvas'), mtx = matC.getContext('2d');
      const polyC = $('polygon-canvas'), ptx = polyC.getContext('2d');

      let W = 0, H = 0, DPR = 1;
      let stars = [], gems = [], meteor = null, drops = [];
      let warp = 0, warping = false;
      const pointer = { x: -9999, y: -9999, px: 0, py: 0 };   // px/py = parallax -1..1
      const cam = { x: 0, y: 0 };

      function sizeCanvas(c, ctx) {
        c.width = W * DPR; c.height = H * DPR;
        ctx.setTransform(DPR, 0, 0, DPR, 0, 0);
      }

      // ===================== NEBULA + PLANET (isang beses lang iginuguhit) =====================
      const seed = Math.random() * 100;
      const hash = (x, y) => { const s = Math.sin(x * 127.1 + y * 311.7 + seed) * 43758.5453; return s - Math.floor(s); };
      function noise(x, y) {
        const xi = Math.floor(x), yi = Math.floor(y), xf = x - xi, yf = y - yi;
        const u = xf * xf * (3 - 2 * xf), v = yf * yf * (3 - 2 * yf);
        const a = hash(xi, yi), b = hash(xi + 1, yi), c = hash(xi, yi + 1), d = hash(xi + 1, yi + 1);
        return a + (b - a) * u + (c - a) * v + (a - b - c + d) * u * v;
      }
      function fbm(x, y) {
        let sum = 0, amp = .5;
        for (let i = 0; i < 5; i++) { sum += amp * noise(x, y); x *= 2.03; y *= 2.03; amp *= .5; }
        return sum;
      }

      function paintSpace() {
        const nw = Math.ceil(W / 3), nh = Math.ceil(H / 3);
        const off = document.createElement('canvas');
        off.width = nw; off.height = nh;
        const octx = off.getContext('2d');
        const img = octx.createImageData(nw, nh);
        const unit = Math.max(nw, nh) / 4;
        for (let y = 0; y < nh; y++) {
          for (let x = 0; x < nw; x++) {
            const u = x / unit, v = y / unit;
            const q = fbm(u * 1.3, v * 1.3);
            const cloud = fbm(u * 2 + q * 2.2, v * 2 + q * 2.2);
            const dust = fbm(u * 4 + 9 - q, v * 4 + 3 + q);
            // pahilis na milky way band
            const d = (y / nh - .5) + (x / nw - .5) * .55 + (q - .5) * .35;
            const band = Math.exp(-d * d * 14);
            let light = Math.max(0, cloud - .34) * 2.4 * (.18 + band);
            light *= 1 - clamp((dust - .48) * 3.2, 0, .85) * band;   // madilim na dust lanes
            const cool = clamp((fbm(u + 20, v + 20) - .45) * 3, 0, 1); // konting asul para natural
            const i = (y * nw + x) * 4;
            img.data[i]     = 2 + light * (215 - cool * 130);
            img.data[i + 1] = 2 + light * (150 - cool * 50);
            img.data[i + 2] = 5 + light * (75 + cool * 120) + light * light * 60;
            img.data[i + 3] = 255;
          }
        }
        octx.putImageData(img, 0, 0);
        sctx.imageSmoothingQuality = 'high';
        sctx.drawImage(off, 0, 0, W, H);

        // malalayong bituin, mas siksik sa band
        const far = Math.floor(W * H / 500);
        for (let i = 0; i < far; i++) {
          const x = Math.random() * W;
          const onBand = Math.random() < .6;
          const y = onBand ? H * (.5 - (x / W - .5) * .55) + (rand(-1, 1) + rand(-1, 1)) * H * .14 : Math.random() * H;
          sctx.globalAlpha = rand(.08, .6);
          sctx.fillStyle = Math.random() < .2 ? '#ffd9a0' : Math.random() < .2 ? '#bcd4ff' : '#fff';
          const s = rand(.4, 1.1);
          sctx.fillRect(x, y, s, s);
        }
        sctx.globalAlpha = 1;
        paintPlanet();
      }

      function paintPlanet() {
        const R = Math.min(W, H) * .2;
        const cx = W * (W < 700 ? .92 : .86), cy = H * (W < 700 ? .13 : .2);
        const ring = front => {
          sctx.save();
          sctx.translate(cx, cy); sctx.rotate(-.38);
          for (let i = 0; i < 16; i++) {
            sctx.beginPath();
            sctx.ellipse(0, 0, R * (1.35 + i * .045), R * (1.35 + i * .045) * .26, 0, front ? 0 : Math.PI, front ? Math.PI : Math.PI * 2);
            sctx.strokeStyle = `rgba(225,190,125,${i === 9 ? .03 : .08 + hash(i, 3) * .26})`;
            sctx.lineWidth = R * .034;
            sctx.stroke();
          }
          sctx.restore();
        };

        const atmos = sctx.createRadialGradient(cx, cy, R * .95, cx, cy, R * 1.3);
        atmos.addColorStop(0, 'rgba(255,196,90,.28)'); atmos.addColorStop(1, 'rgba(255,196,90,0)');
        sctx.fillStyle = atmos; sctx.beginPath(); sctx.arc(cx, cy, R * 1.3, 0, Math.PI * 2); sctx.fill();
        ring(false);

        sctx.save();
        sctx.beginPath(); sctx.arc(cx, cy, R, 0, Math.PI * 2); sctx.clip();
        sctx.fillStyle = '#8a632c'; sctx.fillRect(cx - R, cy - R, R * 2, R * 2);
        sctx.translate(cx, cy); sctx.rotate(-.38);
        for (let y = -R; y < R; y += 2) {   // ulap na guhit
          const n = fbm(y / R * 5 + 40, 7);
          sctx.fillStyle = n > .5 ? `rgba(255,222,160,${(n - .5) * 1.5})` : `rgba(60,30,8,${(.5 - n) * 1.5})`;
          sctx.fillRect(-R * 1.2, y, R * 2.4, 2.5);
        }
        sctx.rotate(.38);
        const shade = sctx.createRadialGradient(-R * .55, R * .4, R * .1, -R * .2, R * .15, R * 1.55);
        shade.addColorStop(0, 'rgba(255,240,200,.18)');
        shade.addColorStop(.45, 'rgba(0,0,0,.25)');
        shade.addColorStop(.85, 'rgba(0,0,0,.95)');
        sctx.fillStyle = shade; sctx.fillRect(-R, -R, R * 2, R * 2);
        sctx.restore();
        ring(true);
      }

      // ===================== MALALAPIT NA BITUIN =====================
      function buildStars() {
        const count = Math.min(380, Math.floor(W * H / 4500));
        stars = Array.from({ length: count }, () => ({
          x: rand(0, W), y: rand(0, H), z: rand(.2, 1),
          t: rand(0, 6.28), s: rand(.008, .035),
          spike: Math.random() < .025,
          c: ['255,255,255', '255,226,160', '190,212,255'][Math.floor(Math.random() * 3)]
        }));
      }
      function drawStars() {
        stx.clearRect(0, 0, W, H);
        const cx = W / 2, cy = H / 2;
        for (const s of stars) {
          s.t += s.s;
          s.x += s.z * .03;
          if (s.x > W + 5) s.x = -5;
          let x = s.x - cam.x * s.z * 28, y = s.y - cam.y * s.z * 28;
          const a = .45 + Math.sin(s.t) * .35;
          const r = s.z * 1.3;
          if (warp > 0) {   // hyperspace
            const dx = x - cx, dy = y - cy, k = warp * warp * s.z * 2.5;
            stx.strokeStyle = `rgba(${s.c},${Math.min(1, a + warp)})`;
            stx.lineWidth = r;
            stx.beginPath(); stx.moveTo(x + dx * k * .35, y + dy * k * .35); stx.lineTo(x + dx * k, y + dy * k); stx.stroke();
            continue;
          }
          stx.fillStyle = `rgba(${s.c},${a})`;
          stx.beginPath(); stx.arc(x, y, r, 0, Math.PI * 2); stx.fill();
          if (s.spike) {   // parang lens ng telescope
            const len = 9 + a * 10;
            const g = stx.createRadialGradient(x, y, 0, x, y, len);
            g.addColorStop(0, `rgba(${s.c},${a})`); g.addColorStop(1, `rgba(${s.c},0)`);
            stx.fillStyle = g;
            stx.fillRect(x - len, y - .6, len * 2, 1.2);
            stx.fillRect(x - .6, y - len, 1.2, len * 2);
            stx.beginPath(); stx.arc(x, y, r * 3, 0, Math.PI * 2); stx.fill();
          }
        }
        if (!still && !meteor && Math.random() < .005) meteor = { x: rand(W * .2, W), y: rand(0, H * .4), life: 1 };
        if (meteor) {
          const g = stx.createLinearGradient(meteor.x, meteor.y, meteor.x + 170, meteor.y - 80);
          g.addColorStop(0, `rgba(255,248,220,${meteor.life})`); g.addColorStop(1, 'rgba(255,200,90,0)');
          stx.strokeStyle = g; stx.lineWidth = 2;
          stx.beginPath(); stx.moveTo(meteor.x, meteor.y); stx.lineTo(meteor.x + 170, meteor.y - 80); stx.stroke();
          meteor.x -= 13; meteor.y += 6.1; meteor.life -= .017;
          if (meteor.life <= 0) meteor = null;
        }
      }

      // ===================== MATRIX RAIN =====================
      const chars = 'ｱｳｴｵｶｷｹｺｻｼｽｾｿﾀﾂﾃﾅﾆﾇﾈﾊﾋﾎﾏﾐﾑﾒﾓﾔﾕﾗﾘﾜ0123456789$+-*/=<>';
      function drawMatrix() {
        mtx.globalCompositeOperation = 'destination-out';   // para hindi tumakip sa nebula
        mtx.fillStyle = 'rgba(0,0,0,.09)';
        mtx.fillRect(0, 0, W, H);
        mtx.globalCompositeOperation = 'source-over';
        mtx.font = '14px monospace';
        mtx.fillStyle = '#FFE27A';
        drops.forEach((d, i) => {
          mtx.fillText(chars[Math.floor(Math.random() * chars.length)], i * 18, d * 16);
          drops[i] = d * 16 > H && Math.random() > .975 ? 0 : d + 1;
        });
      }

      // ===================== 3D CRYSTALS =====================
      const goldFallback = [245, 197, 66];
      function createGem(i) {
        const data = libraryData.length ? libraryData[i % libraryData.length] : null;
        const n = clamp(data ? +data.sides || 5 : 3 + (i % 4), 3, 10);
        const small = Math.min(W, H) < 600;
        const z = rand(.55, 1);
        // ilagay sa paligid, hindi sa likod ng logo
        let x, y, tries = 0;
        do { x = rand(50, W - 50); y = rand(60, H - 90); }
        while (++tries < 30 && Math.hypot((x - W / 2) / 1.6, y - H / 2) < Math.min(230, H * .3));
        const verts = [[0, -1.45, 0], [0, 1.45, 0]];
        for (let k = 0; k < n; k++) {
          const a = k / n * Math.PI * 2;
          verts.push([Math.cos(a), 0, Math.sin(a)]);
        }
        const faces = [];
        for (let k = 0; k < n; k++) {
          const a = 2 + k, b = 2 + (k + 1) % n;
          faces.push([0, a, b], [1, b, a]);
        }
        return {
          data, n, verts, faces, x, y, z,
          color: data ? [+data.color_r, +data.color_g, +data.color_b] : goldFallback,
          radius: (small ? 30 : 46) * z,
          rx: rand(-.4, .4), ry: rand(0, 6.28), spin: rand(.004, .011) * (Math.random() < .5 ? -1 : 1),
          vx: rand(-.12, .12), vy: rand(-.12, .12), bob: rand(0, 6.28), glow: 0, sx: x, sy: y
        };
      }
      function buildGems() {
        const count = Math.max(libraryData.length, clamp(Math.floor(W * H / 80000), 5, 16));
        gems = Array.from({ length: count }, (_, i) => createGem(i)).sort((a, b) => a.z - b.z);
      }

      function gemAt(x, y) {
        for (let i = gems.length - 1; i >= 0; i--) {
          const g = gems[i];
          if (Math.hypot(x - g.sx, y - g.sy) <= g.radius * 1.25 + 8) return g;
        }
        return null;
      }

      function drawGems() {
        ptx.clearRect(0, 0, W, H);
        const hovered = gemAt(pointer.x, pointer.y);
        polyC.style.cursor = hovered ? 'pointer' : 'default';

        for (const g of gems) {
          if (!still && g !== hovered) {
            g.x += g.vx; g.y += g.vy; g.bob += .012;
            if (g.x < -70) g.x = W + 70; if (g.x > W + 70) g.x = -70;
            if (g.y < -70) g.y = H + 70; if (g.y > H + 70) g.y = -70;
          }
          g.glow += ((g === hovered ? 1 : 0) - g.glow) * .12;
          if (!still) g.ry += g.spin + g.glow * .025;
          g.sx = g.x - cam.x * g.z * 45;
          g.sy = g.y - cam.y * g.z * 45 + Math.sin(g.bob) * 7;

          const R = g.radius * (1 + g.glow * .25);
          const cy = Math.cos(g.ry), sy = Math.sin(g.ry), cx = Math.cos(g.rx), sx = Math.sin(g.rx);
          const pts = g.verts.map(([x, y, z]) => {
            const x1 = x * cy + z * sy, z1 = z * cy - x * sy;
            const y1 = y * cx - z1 * sx, z2 = y * sx + z1 * cx;
            const p = 4 / (4 - z2);   // perspective
            return [x1, y1, z2, g.sx + x1 * R * p, g.sy + y1 * R * p];
          });

          const [cr, cg, cb] = g.color;
          const aura = ptx.createRadialGradient(g.sx, g.sy, 0, g.sx, g.sy, R * 2.4);
          aura.addColorStop(0, `rgba(${cr},${cg},${cb},${.2 + g.glow * .25})`);
          aura.addColorStop(1, `rgba(${cr},${cg},${cb},0)`);
          ptx.fillStyle = aura;
          ptx.beginPath(); ptx.arc(g.sx, g.sy, R * 2.4, 0, Math.PI * 2); ptx.fill();

          g.faces.map(f => {
            const [a, b, c] = f.map(i => pts[i]);
            const u = [b[0] - a[0], b[1] - a[1], b[2] - a[2]], v = [c[0] - a[0], c[1] - a[1], c[2] - a[2]];
            let nx = u[1] * v[2] - u[2] * v[1], ny = u[2] * v[0] - u[0] * v[2], nz = u[0] * v[1] - u[1] * v[0];
            const len = Math.hypot(nx, ny, nz) || 1;
            // siguraduhing palabas ang normal
            if (nx * (a[0] + b[0] + c[0]) + ny * (a[1] + b[1] + c[1]) + nz * (a[2] + b[2] + c[2]) < 0) { nx = -nx; ny = -ny; nz = -nz; }
            return { pts: [a, b, c], z: a[2] + b[2] + c[2], nx: nx / len, ny: ny / len, nz: nz / len };
          }).sort((p, q) => p.z - q.z).forEach(f => {
            // ilaw galing sa kaliwang itaas
            const diffuse = Math.max(0, f.nx * -.55 + f.ny * -.6 + f.nz * .58);
            const spec = Math.pow(diffuse, 18) * 210;
            const k = .18 + diffuse * .85 + g.glow * .2;
            ptx.beginPath();
            f.pts.forEach((p, i) => i ? ptx.lineTo(p[3], p[4]) : ptx.moveTo(p[3], p[4]));
            ptx.closePath();
            ptx.fillStyle = `rgba(${Math.min(255, cr * k + spec)},${Math.min(255, cg * k + spec)},${Math.min(255, cb * k + spec)},${f.nz > 0 ? .86 : .4})`;
            ptx.fill();
            ptx.strokeStyle = `rgba(255,246,215,${.16 + diffuse * .4 + g.glow * .3})`;
            ptx.lineWidth = .8;
            ptx.stroke();
          });

          // pangalan (laging kita kapag naka-hover)
          if (g.data && g.glow > .05) {
            ptx.font = '700 12px system-ui, sans-serif';
            ptx.textAlign = 'center'; ptx.textBaseline = 'middle';
            const tw = ptx.measureText(g.data.name).width + 24;
            const lx = clamp(g.sx, tw / 2 + 6, W - tw / 2 - 6), ly = g.sy + R * 1.6 + 18;
            ptx.globalAlpha = g.glow;
            ptx.fillStyle = 'rgba(10,8,3,.88)';
            ptx.strokeStyle = 'rgba(245,197,66,.55)';
            ptx.beginPath();
            if (ptx.roundRect) ptx.roundRect(lx - tw / 2, ly - 13, tw, 26, 13); else ptx.rect(lx - tw / 2, ly - 13, tw, 26);
            ptx.fill(); ptx.stroke();
            ptx.fillStyle = '#FFF6C9';
            ptx.fillText(g.data.name, lx, ly);
            ptx.globalAlpha = 1;
          }
        }
      }

      // ===================== INPUT =====================
      window.addEventListener('pointermove', e => {
        pointer.x = e.clientX; pointer.y = e.clientY;
        if (!still) { pointer.px = e.clientX / W * 2 - 1; pointer.py = e.clientY / H * 2 - 1; }
      }, { passive: true });
      document.addEventListener('pointerleave', () => { pointer.x = pointer.y = -9999; });
      polyC.addEventListener('pointerup', e => { if (e.pointerType !== 'mouse') pointer.x = pointer.y = -9999; });
      polyC.addEventListener('click', e => { const g = gemAt(e.clientX, e.clientY); if (g) openModal(g); });

      // warp transition papuntang portfolio
      const logo = document.querySelector('.company-logo');
      logo.addEventListener('click', e => {
        if (still || e.metaKey || e.ctrlKey || e.shiftKey || e.button !== 0) return;
        e.preventDefault();
        if (warping) return;
        warping = true;
        document.body.classList.add('warping');
        setTimeout(() => { window.location.href = logo.href; }, 850);
      });
      window.addEventListener('pageshow', () => {   // kapag nag-Back ang user
        warping = false; warp = 0;
        document.body.classList.remove('warping');
      });

      // ===================== MODAL + FORM -> api.php =====================
      const backdrop = $('modalBackdrop'), form = $('contactForm'), status = $('formStatus'), send = $('modalSend');
      let closeTimer;

      function openModal(gem) {
        const d = gem.data || {};
        clearTimeout(closeTimer);
        $('modalTitle').textContent = d.name || 'Item';
        $('modalSubtitle').textContent = d.category || 'Category';
        $('modalDesc').textContent = d.description || '';
        $('modalShape').setAttribute('points', Array.from({ length: gem.n }, (_, i) => {
          const a = i / gem.n * Math.PI * 2 - Math.PI / 2;
          return `${12 + Math.cos(a) * 10},${12 + Math.sin(a) * 10}`;
        }).join(' '));
        form.reset();
        $('itemId').value = d.id ?? '';
        status.textContent = ''; status.className = 'form-status';
        backdrop.classList.add('active');
        document.body.classList.add('modal-open');
        if (window.matchMedia('(pointer: fine)').matches) setTimeout(() => $('email').focus(), 80);
      }
      function closeModal() {
        clearTimeout(closeTimer);
        backdrop.classList.remove('active');
        document.body.classList.remove('modal-open');
        if (document.activeElement) document.activeElement.blur();
      }
      $('modalClose').addEventListener('click', closeModal);
      backdrop.addEventListener('click', e => { if (e.target === backdrop) closeModal(); });
      document.addEventListener('keydown', e => { if (e.key === 'Escape') closeModal(); });

      form.addEventListener('submit', async e => {
        e.preventDefault();
        status.textContent = 'Sending...'; status.className = 'form-status';
        send.disabled = true;
        const payload = {
          email: $('email').value.trim(),
          name: $('name').value.trim(),
          message: $('message').value.trim(),
          item_id: $('itemId').value || null
        };
        try {
          const res = await fetch('api.php?action=save', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(payload)
          });
          const data = await res.json();
          if (data.ok) {
            status.textContent = '✔ Message saved. Salamat!'; status.className = 'form-status ok';
            form.reset();
            closeTimer = setTimeout(closeModal, 1400);
          } else {
            status.textContent = '✖ ' + (data.error || 'Failed to save.'); status.className = 'form-status err';
          }
        } catch (err) {
          status.textContent = '✖ Network error.'; status.className = 'form-status err';
        } finally {
          send.disabled = false;
        }
      });

      // ===================== INIT + LOOP =====================
      function resize() {
        W = window.innerWidth; H = window.innerHeight;
        DPR = Math.min(window.devicePixelRatio || 1, 2);
        sizeCanvas(space, sctx); sizeCanvas(starC, stx); sizeCanvas(matC, mtx); sizeCanvas(polyC, ptx);
        paintSpace(); buildStars(); buildGems();
        drops = Array.from({ length: Math.ceil(W / 18) }, () => Math.floor(rand(-40, H / 16)));
      }

      let last = 0, matrixAt = 0;
      function loop(now) {
        requestAnimationFrame(loop);
        if (now - last < 15) return;   // ~60fps lang kahit 120Hz ang screen
        last = now;
        cam.x += (pointer.px - cam.x) * .04;
        cam.y += (pointer.py - cam.y) * .04;
        if (warping) warp = Math.min(1, warp + .022);
        space.style.transform = `scale(1.06) translate(${-cam.x * 8}px, ${-cam.y * 8}px)`;
        drawStars();
        drawGems();
        if (!still && now - matrixAt > 70) { matrixAt = now; drawMatrix(); }
      }

      resize();
      requestAnimationFrame(loop);

      let resizeTimer;
      window.addEventListener('resize', () => {
        clearTimeout(resizeTimer);
        resizeTimer = setTimeout(() => {
          // huwag i-rebuild kapag keyboard o address bar lang ng phone
          if (document.body.classList.contains('modal-open')) return;
          if (window.innerWidth !== W || Math.abs(window.innerHeight - H) > 150) resize();
        }, 250);
      });
      new MutationObserver(() => {
        if (!document.body.classList.contains('modal-open') && window.innerWidth !== W) resize();
      }).observe(document.body, { attributes: true, attributeFilter: ['class'] });
    })();
  </script>

  <script src="logo.js?v=5"></script>
</body>
</html>