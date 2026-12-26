<?php
require __DIR__ . '/auth.php';

$err = '';
$u   = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $u = trim((string)($_POST['username'] ?? ''));
    $p = (string)($_POST['password'] ?? '');
    if (admin_login($u, $p)) {
        header('Location: /tes_web/' . SECRET_PATH . '/inbox.php');
        exit;
    }
    $err = 'Mali ang username o password.';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="robots" content="noindex,nofollow,noarchive">
<title>Login</title>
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
  .field { position: relative; margin-bottom: 1rem; text-align: left; }
  .field input { width: 100%; padding: 1.45rem 1rem .6rem; font-size: 1rem; color: var(--bright); background: rgba(255,255,255,.04); border: 1px solid var(--line); border-radius: 14px; outline: none; transition: border-color .25s, box-shadow .25s; }
  .field input:focus { border-color: var(--light); box-shadow: 0 0 0 4px rgba(245,197,66,.14); }
  .field input:-webkit-autofill { -webkit-text-fill-color: var(--bright); -webkit-box-shadow: 0 0 0 40px #1b1508 inset; }
  .field label { position: absolute; left: 1rem; top: 1.05rem; color: var(--muted); pointer-events: none; transition: all .25s var(--ease); }
  .field input:focus + label, .field input:not(:placeholder-shown) + label { top: .45rem; font-size: .62rem; letter-spacing: .18em; text-transform: uppercase; color: var(--main); }
  .field.pw input { padding-right: 4.6rem; }
  .toggle { position: absolute; right: .6rem; top: 50%; translate: 0 -50%; padding: .35rem .6rem; font-size: .66rem; letter-spacing: .12em; text-transform: uppercase; color: var(--light); background: none; border: 0; cursor: pointer; }
  .enter { width: 100%; margin-top: .4rem; padding: 1rem; border: 0; border-radius: 999px; cursor: pointer; font-size: .8rem; font-weight: 800; letter-spacing: .22em; text-transform: uppercase; color: #1a1204; background: linear-gradient(100deg, var(--light), var(--main), var(--mid)); transition: transform .3s var(--ease), box-shadow .3s; }
  .enter:hover { transform: translateY(-3px); box-shadow: 0 12px 30px rgba(245,197,66,.32); }
  .enter:disabled { opacity: .65; cursor: wait; }
  .err { margin-bottom: 1rem; padding: .75rem; font-size: .86rem; color: #ffb0b0; background: rgba(255,90,90,.1); border: 1px solid rgba(255,120,120,.35); border-radius: 12px; }
  .box.shake { animation: shake .5s ease both; }
  @keyframes shake { 20%, 60% { translate: -10px 0; } 40%, 80% { translate: 10px 0; } }
  @media (prefers-reduced-motion: reduce) { *, *::before, *::after { animation: none !important; transition: none !important; } }
</style>
</head>
<body>
<canvas id="stars"></canvas>

<form class="box<?= $err ? ' shake' : '' ?>" method="post" id="loginForm">
  <canvas id="logo-canvas" width="420" height="200"></canvas>
  <h1>Admin Login</h1>
  <?php if ($err): ?><div class="err" role="alert"><?= htmlspecialchars($err) ?></div><?php endif; ?>
  <div class="field">
    <input type="text" id="username" name="username" placeholder=" " value="<?= htmlspecialchars($u, ENT_QUOTES, 'UTF-8') ?>" autocomplete="username" required <?= $err ? '' : 'autofocus' ?>>
    <label for="username">Username</label>
  </div>
  <div class="field pw">
    <input type="password" id="password" name="password" placeholder=" " autocomplete="current-password" required <?= $err ? 'autofocus' : '' ?>>
    <label for="password">Password</label>
    <button type="button" class="toggle" id="toggle" aria-label="Show password">Show</button>
  </div>
  <button type="submit" class="enter" id="enter">Enter</button>
</form>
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
<script>
  const pw = document.getElementById('password'), toggle = document.getElementById('toggle'), enter = document.getElementById('enter');
  toggle.addEventListener('click', () => {
    const show = pw.type === 'password';
    pw.type = show ? 'text' : 'password';
    toggle.textContent = show ? 'Hide' : 'Show';
    toggle.setAttribute('aria-label', show ? 'Hide password' : 'Show password');
  });
  document.getElementById('loginForm').addEventListener('submit', () => { enter.disabled = true; enter.textContent = 'Checking…'; });
  addEventListener('pageshow', () => { enter.disabled = false; enter.textContent = 'Enter'; });
</script>
<script src="logo.js?v=5"></script>
</body>
</html>