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
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta name="robots" content="noindex,nofollow,noarchive">
  <title>Galaxy Library — Landing</title>
  <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
    html, body { width: 100%; height: 100%; overflow: hidden; background: #000; font-family: system-ui, -apple-system, sans-serif; color: #fff; }

    /* GOLD THEME VARIABLES */
    :root {
      --gold-bright: #FFF6C9;
      --gold-light:  #FFE27A;
      --gold-main:   #F5C542;
      --gold-mid:    #D4A017;
      --gold-deep:   #A67C0A;
      --gold-glow:   rgba(245,197,66,.6);
      --gold-soft:   rgba(245,197,66,.25);
    }

    .space-bg {
      position: fixed; inset: 0; z-index: 0;
      background:
        radial-gradient(ellipse at 20% 30%, rgba(120,90,20,.35) 0%, transparent 50%),
        radial-gradient(ellipse at 80% 70%, rgba(90,70,10,.3) 0%, transparent 50%),
        radial-gradient(ellipse at 50% 50%, rgba(150,110,30,.2) 0%, transparent 60%),
        radial-gradient(circle at 50% 50%, #0a0805 0%, #050402 60%, #000 100%);
    }
    #star-canvas   { position: fixed; inset: 0; width: 100%; height: 100%; z-index: 1; pointer-events: none; }
    #matrix-canvas { position: fixed; inset: 0; width: 100%; height: 100%; z-index: 2; pointer-events: none; opacity: .12; filter: blur(.5px); }
    #polygon-canvas{
      position: fixed;
      inset: 0;
      width: 100%;
      height: 100%;
      z-index: 3;
      pointer-events: auto;     /* ← DAPAT NANDITO */
    }

    .content {
      position: relative; z-index: 4; ...
    }

    /* ============================================================
       GOLD COMPANY LOGO — clickable -> portfolio.php
       ============================================================ */
        .company-logo {
      position: fixed;
      top: 1.25rem;
      left: 1.25rem;
      z-index: 20;
      display: block;
      background: none;
      border: 0;
      box-shadow: none;
      border-radius: 0;
      padding: 0;
      margin: 0;
      text-decoration: none;
      cursor: pointer;
      pointer-events: auto;
      user-select: none;
      -webkit-backdrop-filter: none;
      backdrop-filter: none;
      filter: none;
      transition: transform .25s ease;
      outline: none;
    }
    .company-logo:hover  { transform: scale(1.04); }
    .company-logo:active { transform: scale(.99); }

    #logo-canvas {
      width: auto;
      height: 48px;
      display: block;
      background: transparent;
      border: 0;
      box-shadow: none;
      filter: none;
    }
    @media (max-width: 640px) {
      .company-logo { top: .8rem; left: .8rem; }
      #logo-canvas { height: 38px; }
    }

    #polygon-canvas {
      pointer-events: auto !important;
    }
    .content {
      pointer-events: none !important;
    }
  </style>
</head>
<body>

  <div class="space-bg"></div>
  <canvas id="star-canvas"></canvas>
  <canvas id="matrix-canvas"></canvas>
  <canvas id="polygon-canvas"></canvas>

    <!-- ============================================================
       GOLD COMPANY LOGO — clickable -> portfolio.php
       ============================================================ -->
  <a class="company-logo"
     href="portfolio.php"
     title="Visit our company portfolio"
     aria-label="Good Source Key — View Portfolio">
    <canvas id="logo-canvas" width="600" height="300"></canvas>
  </a>

  <div class="content"></div>

  <!-- MODAL -->
  <div class="modal-backdrop" id="modalBackdrop">
    <div class="modal-card" id="modalCard">
      <div class="modal-icon">
        <svg viewBox="0 0 24 24">
          <polygon points="12 2 22 8.5 18 21 6 21 2 8.5" />
        </svg>
      </div>
      <div class="modal-title"    id="modalTitle">Library Name</div>
      <div class="modal-subtitle" id="modalSubtitle">Category</div>
      <div class="modal-desc"     id="modalDesc">Description here.</div>

      <!-- Contact form -> record_data -->
      <form id="contactForm" autocomplete="off">
        <input type="hidden" id="itemId" name="item_id" value="" />

        <label class="form-label" for="email">Email</label>
        <input class="form-input" type="email" id="email" name="email"
               placeholder="you@example.com" required />

        <label class="form-label" for="name">Name (optional)</label>
        <input class="form-input" type="text" id="name" name="name"
               placeholder="Your name" maxlength="120" />

        <label class="form-label" for="message">Message</label>
        <textarea class="form-textarea" id="message" name="message"
                  placeholder="Write your message..." required></textarea>

        <div class="modal-actions">
          <button type="submit" class="modal-send" id="modalSend">Send</button>
          <button type="button" class="modal-close" id="modalClose">Close</button>
        </div>
        <div class="form-status" id="formStatus"></div>
      </form>
    </div>
  </div>

  <script>
    // Library data from PHP/MySQL
    const libraryData = <?= json_encode($items, JSON_UNESCAPED_UNICODE) ?>;
    // ===================== STARFIELD =====================
    const starCanvas = document.getElementById('star-canvas');
    const starCtx = starCanvas.getContext('2d');
    let stars = [];

    function resizeStars() {
      starCanvas.width = window.innerWidth;
      starCanvas.height = window.innerHeight;
      buildStars();
    }
    function buildStars() {
      stars = [];
      const count = Math.floor((starCanvas.width * starCanvas.height) / 3500);
      for (let i = 0; i < count; i++) {
        stars.push({
          x: Math.random() * starCanvas.width,
          y: Math.random() * starCanvas.height,
          r: Math.random() * 1.4 + 0.3,
          baseAlpha: Math.random() * 0.6 + 0.2,
          twinkle: Math.random() * Math.PI * 2,
          twinkleSpeed: Math.random() * 0.03 + 0.01,
          vx: (Math.random() - 0.5) * 0.05,
          vy: (Math.random() - 0.5) * 0.05,
          color: Math.random() > 0.85 ? '#c8b6ff'
               : (Math.random() > 0.7 ? '#a0d0ff' : '#ffffff')
        });
      }
    }
    function drawStars() {
      starCtx.clearRect(0, 0, starCanvas.width, starCanvas.height);
      for (const s of stars) {
        s.twinkle += s.twinkleSpeed;
        const alpha = s.baseAlpha * (0.6 + Math.sin(s.twinkle) * 0.4);
        s.x += s.vx; s.y += s.vy;
        if (s.x < 0) s.x = starCanvas.width;
        if (s.x > starCanvas.width) s.x = 0;
        if (s.y < 0) s.y = starCanvas.height;
        if (s.y > starCanvas.height) s.y = 0;
        starCtx.beginPath();
        starCtx.arc(s.x, s.y, s.r, 0, Math.PI * 2);
        starCtx.fillStyle = s.color;
        starCtx.globalAlpha = alpha;
        starCtx.fill();
        if (s.r > 1.1) {
          starCtx.globalAlpha = alpha * 0.3;
          starCtx.beginPath();
          starCtx.arc(s.x, s.y, s.r * 3, 0, Math.PI * 2);
          starCtx.fill();
        }
      }
      starCtx.globalAlpha = 1;
      requestAnimationFrame(drawStars);
    }
    resizeStars(); drawStars();

    // ===================== MATRIX RAIN =====================
    const matrixCanvas = document.getElementById('matrix-canvas');
    const matrixCtx = matrixCanvas.getContext('2d');
    function resizeMatrix() {
      matrixCanvas.width = window.innerWidth;
      matrixCanvas.height = window.innerHeight;
    }
    resizeMatrix();

    const matrixChars = 'ｦｱｳｴｵｶｷｹｺｻｼｽｾｿﾀﾂﾃﾅﾆﾇﾈﾊﾋﾎﾏﾐﾑﾒﾓﾔﾕﾗﾘﾜ0123456789ABCDEFGHIJKLMNOPQRSTUVWXYZ$+-*/=%"\'#&_(),.;:?!\\|{}<>[]^~';
    const fontSize = 14;
    let columns = Math.floor(matrixCanvas.width / fontSize);
    let drops = Array(columns).fill(1);
    function drawMatrix() {
      matrixCtx.fillStyle = 'rgba(0,0,0,0.08)';
      matrixCtx.fillRect(0, 0, matrixCanvas.width, matrixCanvas.height);
      matrixCtx.font = `${fontSize}px 'Courier New', monospace`;
      for (let i = 0; i < drops.length; i++) {
        const char = matrixChars[Math.floor(Math.random() * matrixChars.length)];
        const x = i * fontSize;
        const y = drops[i] * fontSize;
        matrixCtx.fillStyle = '#c8ffcc';
        matrixCtx.fillText(char, x, y);
        matrixCtx.fillStyle = 'rgba(0,255,65,0.6)';
        matrixCtx.fillText(matrixChars[Math.floor(Math.random() * matrixChars.length)], x, y - fontSize);
        if (y > matrixCanvas.height && Math.random() > 0.975) drops[i] = 0;
        drops[i]++;
      }
    }
    setInterval(drawMatrix, 50);

    // ===================== POLYGONS =====================
    const polyCanvas = document.getElementById('polygon-canvas');
    const polyCtx = polyCanvas.getContext('2d');
    let W, H;
    const shapes = [];
    const mouse = { x: -9999, y: -9999, radius: 160 };

    // const galaxyColors = [
    //   { r: 150, g: 120, b: 255 },
    //   { r: 120, g: 160, b: 255 },
    //   { r: 200, g: 130, b: 255 },
    //   { r: 130, g: 200, b: 255 },
    //   { r: 255, g: 150, b: 220 },
    //   { r: 180, g: 180, b: 255 }
    // ];

        const galaxyColors = [
      { r: 245, g: 197, b: 66 },
      { r: 255, g: 226, b: 122 },
      { r: 212, g: 160, b: 23 },
      { r: 255, g: 246, b: 201 },
      { r: 166, g: 124, b: 10 },
      { r: 255, g: 200, b: 80 }
    ];

    function randomRange(min, max) { return Math.random() * (max - min) + min; }

    function buildShapes() {
      shapes.length = 0;
      const count = Math.max(libraryData.length, Math.floor((W * H) / 28000));
      for (let i = 0; i < count; i++) {
        shapes.push(createShape(i));
      }
    }
        function createShape(index) {
      const data = libraryData[index % libraryData.length];
      const col = data
        ? { r: +data.color_r, g: +data.color_g, b: +data.color_b }
        : galaxyColors[Math.floor(Math.random() * galaxyColors.length)];
      const sides = data ? +data.sides : Math.floor(randomRange(3, 7));
      return {
        id: data ? +data.id : null,
        x: randomRange(0, W),
        y: randomRange(0, H),
        radius: randomRange(25, 75),
        sides: sides,
        rotation: randomRange(0, Math.PI * 2),
        rotSpeed: randomRange(-0.004, 0.004),
        vx: randomRange(-0.15, 0.15),
        vy: randomRange(-0.15, 0.15),
        baseAlpha: randomRange(0.08, 0.22),
        glow: 0,
        pulse: randomRange(0, Math.PI * 2),
        color: col,
        name: data ? data.name : 'Item',
        category: data ? data.category : 'Category',
        desc: data ? data.description : ''
      };
    }
    function resizePoly() {
      W = polyCanvas.width = window.innerWidth;
      H = polyCanvas.height = window.innerHeight;
      buildShapes();
    }
    function updateMouse(e) {
      const rect = polyCanvas.getBoundingClientRect();
      mouse.x = e.clientX - rect.left;
      mouse.y = e.clientY - rect.top;
    }
    window.addEventListener('mousemove', updateMouse);
    window.addEventListener('mouseleave', () => { mouse.x = -9999; mouse.y = -9999; });
    window.addEventListener('touchmove', (e) => updateMouse(e.touches[0]), { passive: true });
    window.addEventListener('touchend', () => { mouse.x = -9999; mouse.y = -9999; });

    polyCanvas.style.pointerEvents = 'auto';
    polyCanvas.addEventListener('click', (e) => {
      const rect = polyCanvas.getBoundingClientRect();
      const cx = e.clientX - rect.left;
      const cy = e.clientY - rect.top;
      for (let i = shapes.length - 1; i >= 0; i--) {
        const s = shapes[i];
        const dx = cx - s.x, dy = cy - s.y;
        if (Math.sqrt(dx*dx + dy*dy) <= s.radius + 10) { openModal(s); break; }
      }
    });

    function drawPolygon(ctx, x, y, radius, sides, rotation) {
      ctx.beginPath();
      for (let i = 0; i < sides; i++) {
        const angle = rotation + (i * Math.PI * 2) / sides;
        const px = x + Math.cos(angle) * radius;
        const py = y + Math.sin(angle) * radius;
        if (i === 0) ctx.moveTo(px, py); else ctx.lineTo(px, py);
      }
      ctx.closePath();
    }
    function animatePoly() {
      polyCtx.fillStyle = 'rgba(5,5,20,0.35)';
      polyCtx.fillRect(0, 0, W, H);
      for (const s of shapes) {
        const dx = mouse.x - s.x, dy = mouse.y - s.y;
        const dist = Math.sqrt(dx*dx + dy*dy);
        let targetGlow = 0;
        if (dist < mouse.radius) targetGlow = 1 - dist / mouse.radius;
        s.glow += (targetGlow - s.glow) * 0.12;
        s.x += s.vx; s.y += s.vy;
        s.rotation += s.rotSpeed;
        s.pulse += 0.02;
        if (s.x < -100) s.x = W + 100;
        if (s.x > W + 100) s.x = -100;
        if (s.y < -100) s.y = H + 100;
        if (s.y > H + 100) s.y = -100;

        const pulseAlpha = 0.85 + Math.sin(s.pulse) * 0.15;
        const alpha = Math.min(1, s.baseAlpha + s.glow * 0.8) * pulseAlpha;
        const r = Math.floor(s.color.r * (0.6 + s.glow * 0.4));
        const g = Math.floor(s.color.g * (0.6 + s.glow * 0.4));
        const b = Math.floor(s.color.b * (0.6 + s.glow * 0.4));

        polyCtx.save();
        polyCtx.translate(s.x, s.y);
        polyCtx.rotate(s.rotation);
        if (s.glow > 0.02) {
          polyCtx.shadowColor = `rgba(${s.color.r},${s.color.g},${s.color.b},${s.glow})`;
          polyCtx.shadowBlur = 30 * s.glow;
        }
        drawPolygon(polyCtx, 0, 0, s.radius, s.sides, 0);
        polyCtx.strokeStyle = `rgba(${r},${g},${b},${alpha})`;
        polyCtx.lineWidth = 1 + s.glow * 2.5;
        polyCtx.stroke();
        polyCtx.fillStyle = `rgba(${r},${g},${b},${alpha * (0.15 + s.glow * 0.5)})`;
        polyCtx.fill();

        if (s.glow > 0.4) {
          drawPolygon(polyCtx, 0, 0, s.radius * 0.6, s.sides, 0);
          polyCtx.strokeStyle = `rgba(255,255,255,${s.glow * 0.5})`;
          polyCtx.lineWidth = 1;
          polyCtx.stroke();
        }
        if (s.glow > 0.35) {
          polyCtx.save();
          polyCtx.rotate(-s.rotation);
          polyCtx.font = '600 11px system-ui, sans-serif';
          polyCtx.textAlign = 'center';
          polyCtx.fillStyle = `rgba(${s.color.r},${s.color.g},${s.color.b},${s.glow})`;
          polyCtx.shadowColor = `rgba(${s.color.r},${s.color.g},${s.color.b},0.9)`;
          polyCtx.shadowBlur = 10;
          polyCtx.fillText(s.name, 0, s.radius + 18);
          polyCtx.restore();
        }
        polyCtx.restore();
      }
      requestAnimationFrame(animatePoly);
    }

    // ===================== MODAL =====================
    const modalBackdrop = document.getElementById('modalBackdrop');
    const modalCard     = document.getElementById('modalCard');
    const modalTitle    = document.getElementById('modalTitle');
    const modalSubtitle = document.getElementById('modalSubtitle');
    const modalDesc     = document.getElementById('modalDesc');
    const modalClose    = document.getElementById('modalClose');
    const modalSend     = document.getElementById('modalSend');
    const contactForm   = document.getElementById('contactForm');
    const formStatus    = document.getElementById('formStatus');
    const itemIdInput   = document.getElementById('itemId');

    function openModal(shape) {
      modalTitle.textContent    = shape.name;
      modalSubtitle.textContent = shape.category;
      modalDesc.textContent     = shape.desc;
      itemIdInput.value         = shape.id ?? '';
      formStatus.textContent    = '';
      formStatus.className      = 'form-status';
      contactForm.reset();
      itemIdInput.value         = shape.id ?? '';
      modalBackdrop.classList.add('active');

      const ripple = document.createElement('span');
      ripple.className = 'ripple';
      ripple.style.width = ripple.style.height = '100px';
      ripple.style.left = '50%'; ripple.style.top = '50%';
      ripple.style.marginLeft = '-50px'; ripple.style.marginTop = '-50px';
      modalCard.appendChild(ripple);
      setTimeout(() => ripple.remove(), 700);
    }
    function closeModal() { modalBackdrop.classList.remove('active'); }

    modalClose.addEventListener('click', closeModal);
    modalBackdrop.addEventListener('click', (e) => {
      if (e.target === modalBackdrop) closeModal();
    });
    document.addEventListener('keydown', (e) => { if (e.key === 'Escape') closeModal(); });

    // ===================== SUBMIT FORM -> api.php =====================
    contactForm.addEventListener('submit', async (e) => {
      e.preventDefault();
      formStatus.textContent = 'Sending...';
      formStatus.className = 'form-status';
      modalSend.disabled = true;

      const payload = {
        email:   document.getElementById('email').value.trim(),
        name:    document.getElementById('name').value.trim(),
        message: document.getElementById('message').value.trim(),
        item_id: itemIdInput.value || null
      };

      try {
        const res = await fetch('api.php?action=save', {
          method: 'POST',
          headers: { 'Content-Type': 'application/json' },
          body: JSON.stringify(payload)
        });
        const data = await res.json();
        if (data.ok) {
          formStatus.textContent = '✔ Message saved. Salamat!';
          formStatus.className = 'form-status ok';
          contactForm.reset();
          setTimeout(() => { closeModal(); }, 1400);
        } else {
          formStatus.textContent = '✖ ' + (data.error || 'Failed to save.');
          formStatus.className = 'form-status err';
        }
      } catch (err) {
        formStatus.textContent = '✖ Network error.';
        formStatus.className = 'form-status err';
      } finally {
        modalSend.disabled = false;
      }
    });

    // ===================== INIT =====================
    resizePoly();
    animatePoly();

    let resizeTimer;
    window.addEventListener('resize', () => {
      clearTimeout(resizeTimer);
      resizeTimer = setTimeout(() => {
        resizeStars();
        resizeMatrix();
        columns = Math.floor(matrixCanvas.width / fontSize);
        drops = Array(columns).fill(1);
        resizePoly();
      }, 200);
    });
  </script>
    <script>
    window.addEventListener('load', () => {
      setTimeout(() => {
        const pc = document.getElementById('polygon-canvas');
        console.log('=== POLYGON DEBUG ===');
        console.log('canvas:', !!pc);
        console.log('pointerEvents:', pc ? getComputedStyle(pc).pointerEvents : 'N/A');
        console.log('z-index:', pc ? getComputedStyle(pc).zIndex : 'N/A');
        console.log('shapes count:', typeof shapes !== 'undefined' ? shapes.length : 'undefined (shapes not global)');
      }, 1000);
    });
  </script>
  <script src="logo.js"></script>
</body>
</html>