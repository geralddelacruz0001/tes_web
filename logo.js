/* ============================================================
   GOOD SOURCE KEY — Animated Gold Canvas Logo (v4 FINAL)
   - Malinaw na G
   - Walang box, walang blur
   - Transparent background
   - Kasing-laki ng button (height: 48px via CSS)
   ============================================================ */
(function () {
  'use strict';

  const canvas = document.getElementById('logo-canvas');
  if (!canvas) { console.warn('[logo.js] #logo-canvas not found'); return; }
  const ctx = canvas.getContext('2d');

  const W = 420;
  const H = 200;
  canvas.width  = W;
  canvas.height = H;

  const GOLD = {
    bright: '#FFF6C9',
    light:  '#FFE27A',
    main:   '#F5C542',
    mid:    '#D4A017',
    deep:   '#A67C0A',
    white:  '#FFFFFF',
  };

  let t = 0, hover = 0, hoverTarget = 0;

  const wrap = canvas.closest('.company-logo');
  if (wrap) {
    wrap.addEventListener('mouseenter', () => hoverTarget = 1);
    wrap.addEventListener('mouseleave', () => hoverTarget = 0);
    wrap.addEventListener('touchstart', () => hoverTarget = 1, { passive: true });
    wrap.addEventListener('touchend',   () => hoverTarget = 0, { passive: true });
  }

  function goldGradient(x0, y0, x1, y1) {
    const g = ctx.createLinearGradient(x0, y0, x1, y1);
    g.addColorStop(0.00, GOLD.bright);
    g.addColorStop(0.25, GOLD.light);
    g.addColorStop(0.50, GOLD.main);
    g.addColorStop(0.75, GOLD.mid);
    g.addColorStop(1.00, GOLD.deep);
    return g;
  }

  // ============================================================
  //  MALINAW NA "G"
  // ============================================================
  function drawG(cx, cy, scale) {
    ctx.save();
    ctx.translate(cx, cy);
    ctx.scale(scale, scale);

    const outerR = 72;
    const innerR = 40;
    const thickness = outerR - innerR;

    // ---- 1. MAIN C-ARC (open sa right) ----
    ctx.save();
    const startA = -Math.PI * 0.22;
    const endA   =  Math.PI * 1.18;

    ctx.beginPath();
    ctx.arc(0, 0, outerR, startA, endA, false);
    ctx.arc(0, 0, innerR, endA, startA, true);
    ctx.closePath();

    ctx.shadowColor = `rgba(245,197,66,${0.55 + hover * 0.45})`;
    ctx.shadowBlur  = 18 + hover * 22;
    ctx.fillStyle = goldGradient(-outerR, -outerR, outerR, outerR);
    ctx.fill();
    ctx.shadowBlur = 0;

    ctx.lineWidth = 1.5;
    ctx.strokeStyle = 'rgba(255,246,201,0.55)';
    ctx.stroke();
    ctx.restore();

    // ---- 2. CROSSBAR (horizontal, pakanan) ----
    ctx.save();
    const barY = 6;
    const barH = thickness * 0.70;
    const barX = innerR * 0.30;
    const barW = 92;

    ctx.shadowColor = `rgba(245,197,66,${0.5 + hover * 0.4})`;
    ctx.shadowBlur = 14 + hover * 16;

    ctx.beginPath();
    ctx.rect(barX, barY - barH / 2, barW, barH);
    ctx.fillStyle = goldGradient(barX, barY - barH / 2, barX + barW, barY + barH / 2);
    ctx.fill();
    ctx.shadowBlur = 0;
    ctx.restore();

    // ---- 3. KEY TEETH (3 vertical bars sa dulo) ----
    ctx.save();
    ctx.shadowColor = `rgba(245,197,66,${0.5 + hover * 0.4})`;
    ctx.shadowBlur = 12 + hover * 14;

    const teethX = [barX + barW - 36, barX + barW - 20, barX + barW - 4];
    const teethW = 11;
    const teethY = barY + barH / 2 - 1;
    const teethH = 20;

    teethX.forEach((x) => {
      ctx.beginPath();
      ctx.rect(x, teethY, teethW, teethH);
      ctx.fillStyle = goldGradient(x, teethY, x + teethW, teethY + teethH);
      ctx.fill();
    });
    ctx.shadowBlur = 0;
    ctx.restore();

    // ---- 4. CIRCUIT NODES (3 circles + connector lines) ----
    ctx.save();
    const nodeX = barX + 4;
    const nodeY = barY;
    const nodeR = 4.5;

    ctx.strokeStyle = goldGradient(nodeX - 15, nodeY - 25, nodeX + 15, nodeY + 25);
    ctx.lineWidth = 3;
    ctx.lineCap = 'round';
    ctx.shadowColor = 'rgba(245,197,66,0.55)';
    ctx.shadowBlur = 6;

    ctx.beginPath();
    ctx.moveTo(nodeX - 3, nodeY - 17);
    ctx.lineTo(nodeX + 3, nodeY - 17);
    ctx.lineTo(nodeX + 3, nodeY - nodeR);
    ctx.stroke();

    ctx.beginPath();
    ctx.moveTo(nodeX - 3, nodeY + 17);
    ctx.lineTo(nodeX + 3, nodeY + 17);
    ctx.lineTo(nodeX + 3, nodeY + nodeR);
    ctx.stroke();
    ctx.shadowBlur = 0;

    const nodes = [
      { x: nodeX, y: nodeY - 17, r: nodeR - 1 },
      { x: nodeX, y: nodeY,      r: nodeR },
      { x: nodeX, y: nodeY + 17, r: nodeR - 1 },
    ];
    nodes.forEach((n, i) => {
      const pulse = 0.7 + Math.sin(t * 3 + i * 1.3) * 0.3;
      ctx.beginPath();
      ctx.arc(n.x, n.y, n.r, 0, Math.PI * 2);
      ctx.fillStyle = goldGradient(n.x - n.r, n.y - n.r, n.x + n.r, n.y + n.r);
      ctx.shadowColor = `rgba(245,197,66,${0.65 * pulse + hover * 0.3})`;
      ctx.shadowBlur = 10 * pulse + hover * 8;
      ctx.fill();
      ctx.shadowBlur = 0;

      ctx.beginPath();
      ctx.arc(n.x, n.y, n.r * 0.42, 0, Math.PI * 2);
      ctx.fillStyle = GOLD.white;
      ctx.fill();
    });
    ctx.restore();

    ctx.restore();
  }

  // ---- Orbit arcs ----
  function drawOrbits(cx, cy) {
    ctx.save();
    ctx.translate(cx, cy);

    ctx.save();
    ctx.rotate(t * 0.35);
    ctx.beginPath();
    ctx.arc(0, 0, 92, Math.PI * 0.92, Math.PI * 1.48);
    ctx.lineWidth = 5.5;
    ctx.lineCap = 'round';
    ctx.strokeStyle = goldGradient(-92, -92, 92, 92);
    ctx.shadowColor = `rgba(245,197,66,${0.5 + hover * 0.4})`;
    ctx.shadowBlur = 12 + hover * 12;
    ctx.stroke();
    ctx.shadowBlur = 0;
    ctx.restore();

    ctx.save();
    ctx.rotate(-t * 0.45);
    ctx.beginPath();
    ctx.arc(0, 0, 84, Math.PI * 0.55, Math.PI * 1.12);
    ctx.lineWidth = 4;
    ctx.lineCap = 'round';
    ctx.strokeStyle = goldGradient(-84, -84, 84, 84);
    ctx.shadowColor = `rgba(245,197,66,${0.4 + hover * 0.4})`;
    ctx.shadowBlur = 10 + hover * 10;
    ctx.stroke();
    ctx.shadowBlur = 0;
    ctx.restore();

    ctx.save();
    ctx.rotate(t * 0.25);
    ctx.beginPath();
    ctx.arc(0, 0, 88, Math.PI * 1.22, Math.PI * 1.5);
    ctx.lineWidth = 2;
    ctx.lineCap = 'round';
    ctx.strokeStyle = `rgba(255,255,255,${0.55 + hover * 0.4})`;
    ctx.stroke();
    ctx.restore();

    ctx.restore();
  }

  // ---- Brand text ----
  function drawText(startX, cy) {
    ctx.save();
    ctx.textBaseline = 'middle';

    ctx.font = '800 42px system-ui, -apple-system, sans-serif';
    ctx.fillStyle = GOLD.white;
    ctx.fillText('GOOD', startX, cy - 30);

    ctx.font = '800 34px system-ui, -apple-system, sans-serif';
    ctx.fillStyle = goldGradient(startX, cy + 8, startX + 280, cy + 42);
    ctx.shadowColor = `rgba(245,197,66,${0.5 + hover * 0.4})`;
    ctx.shadowBlur = 10 + hover * 10;
    ctx.fillText('SOURCE KEY', startX, cy + 12);
    ctx.shadowBlur = 0;

    ctx.font = '600 11px system-ui, -apple-system, sans-serif';
    ctx.fillStyle = GOLD.light;
    ctx.textAlign = 'center';
    ctx.shadowColor = 'rgba(245,197,66,0.4)';
    ctx.shadowBlur = 5;
    ctx.fillText('—  I T   S E R V I C E S  —', startX + 140, cy + 46);
    ctx.shadowBlur = 0;

    ctx.restore();
  }

  // ---- Shine sweep ----
  function drawShineSweep() {
    const sweepX = ((t * 70) % (W + 240)) - 120;
    ctx.save();
    ctx.globalCompositeOperation = 'lighter';
    const g = ctx.createLinearGradient(sweepX - 90, 0, sweepX + 90, 0);
    g.addColorStop(0.0, 'rgba(255,246,201,0)');
    g.addColorStop(0.5, `rgba(255,246,201,${0.22 + hover * 0.15})`);
    g.addColorStop(1.0, 'rgba(255,246,201,0)');
    ctx.fillStyle = g;
    ctx.fillRect(0, 0, W, H);
    ctx.restore();
  }

  // ---- Render loop ----
  function render() {
    hover += (hoverTarget - hover) * 0.12;
    t += 0.016;

    ctx.clearRect(0, 0, W, H);   // TRANSPARENT — WALANG background fill

    const markCX = 105;
    const markCY = H / 2;
    const markScale = 0.72 + hover * 0.05;

    drawOrbits(markCX, markCY);
    drawG(markCX, markCY, markScale);
    drawText(200, H / 2);
    drawShineSweep();

    requestAnimationFrame(render);
  }
  render();
})();