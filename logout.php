<?php
require __DIR__ . '/auth.php';
admin_logout();
header('Refresh: 3; url=login.php');   // balik sa login pagkalipas ng 3 segundo
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="robots" content="noindex,nofollow,noarchive">
<title>Logged out</title>
<style>
  * { margin: 0; padding: 0; box-sizing: border-box; }
  :root { --bright:#FFF6C9; --light:#FFE27A; --main:#F5C542; --mid:#D4A017; --muted:rgba(255,240,200,.66); --line:rgba(245,197,66,.2); --ease:cubic-bezier(.22,1,.36,1); }
  body { min-height: 100vh; font-family: system-ui, -apple-system, sans-serif; color: var(--bright); background: #050402; overflow-x: hidden; }
  body::before, body::after { content: ''; position: fixed; z-index: -2; width: 70vmax; height: 70vmax; border-radius: 50%; filter: blur(80px); opacity: .28; pointer-events: none; animation: drift 24s ease-in-out infinite alternate; }
  body::before { left: -30vmax; top: -35vmax; background: radial-gradient(circle, #a67c0a, transparent 65%); }
  body::after { right: -30vmax; bottom: -35vmax; background: radial-gradient(circle, #8a560a, transparent 65%); animation-delay: -12s; }
  @keyframes drift { to { transform: translate(8vw, 6vh) scale(1.2); } }
  @keyframes rise { from { opacity: 0; translate: 0 28px; } }
  #stars { position: fixed; inset: 0; width: 100%; height: 100%; z-index: -1; pointer-events: none; }
  #logo-canvas { display: block; height: auto; background: transparent; }
  button, input, a { font-family: inherit; }
  a:focus-visible, button:focus-visible { outline: 2px solid var(--light); outline-offset: 3px; }
  body { display: flex; align-items: center; justify-content: center; padding: 1.5rem; }
  .box { width: min(100%, 400px); padding: 2.4rem 2rem; text-align: center; border-radius: 28px; border: 1px solid rgba(245,197,66,.28); background: linear-gradient(165deg, rgba(36,27,9,.82), rgba(8,7,5,.94) 60%); -webkit-backdrop-filter: blur(14px); backdrop-filter: blur(14px); box-shadow: 0 40px 90px rgba(0,0,0,.65), 0 0 60px rgba(212,160,23,.16), inset 0 1px 0 rgba(255,255,255,.07); animation: rise .9s var(--ease) both; }
  #logo-canvas { width: min(100%, 290px); margin: 0 auto .6rem; }
  h1 { font-size: .8rem; letter-spacing: .32em; text-transform: uppercase; color: var(--main); margin-bottom: 1.6rem; }
  p { color: var(--muted); line-height: 1.7; margin-bottom: 1.4rem; }
  .bar { height: 4px; border-radius: 4px; overflow: hidden; background: rgba(245,197,66,.15); margin-bottom: 1.4rem; }
  .bar::after { content: ''; display: block; height: 100%; background: linear-gradient(90deg, var(--mid), var(--light)); transform-origin: left; animation: fill 3s linear both; }
  @keyframes fill { from { transform: scaleX(0); } }
  a { color: var(--light); font-size: .75rem; letter-spacing: .2em; text-transform: uppercase; text-decoration: none; }
  @media (prefers-reduced-motion: reduce) { *, *::before, *::after { animation: none !important; transition: none !important; } }
</style>
</head>
<body>
<canvas id="stars"></canvas>

<main class="box">
  <canvas id="logo-canvas" width="420" height="200"></canvas>
  <h1>Logged out</h1>
  <p>Naka-logout ka na. Ingat!</p>
  <div class="bar"></div>
  <a href="login.php">Bumalik sa login →</a>
</main>
<script>
  (() => {
    const c = document.getElementById('stars'), x = c.getContext('2d');
    const still = matchMedia('(prefers-reduced-motion: reduce)').matches;
    let s = [];
    function size() {
      c.width = innerWidth; c.height = innerHeight;
      s = Array.from({ length: Math.min(260, Math.floor(c.width * c.height / 6000)) }, () => ({
        x: Math.random() * c.width, y: Math.random() * c.height, r: Math.random() * 1.3 + .3, t: Math.random() * 6.28
      }));
    }
    function draw() {
      x.clearRect(0, 0, c.width, c.height);
      x.fillStyle = '#fff6c9';
      for (const p of s) {
        p.t += .02; p.y -= p.r * .06; if (p.y < 0) p.y = c.height;
        x.globalAlpha = .4 + Math.sin(p.t) * .3;
        x.beginPath(); x.arc(p.x, p.y, p.r, 0, 6.29); x.fill();
      }
      if (!still) requestAnimationFrame(draw);
    }
    size(); draw();
    addEventListener('resize', () => { size(); if (still) draw(); });
  })();
</script>
<script src="logo.js?v=5"></script>
</body>
</html>