<?php
require __DIR__ . '/../auth.php';
require __DIR__ . '/../config.php';
admin_require_login();   // 🔒 guard — hindi makakapasok kung hindi naka-login

// CSRF token para hindi ma-trigger ng ibang website ang delete / mark read
if (session_status() !== PHP_SESSION_ACTIVE) session_start();
if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(32));
$csrf = $_SESSION['csrf'];

function e($v): string { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }

// ------------------------------------------------------------
// Filters
// ------------------------------------------------------------
$q      = trim((string)($_GET['q'] ?? ''));
$filter = (string)($_GET['filter'] ?? 'all');
if (!in_array($filter, ['all', 'unread', 'read'], true)) $filter = 'all';

function inbox_url(string $filter, string $q): string {
    $args = [];
    if ($filter !== 'all') $args['filter'] = $filter;
    if ($q !== '')         $args['q'] = $q;
    return 'inbox.php' . ($args ? '?' . http_build_query($args) : '');
}

// ------------------------------------------------------------
// POST actions: mark read / unread / delete
// ------------------------------------------------------------
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!hash_equals($csrf, (string)($_POST['csrf'] ?? ''))) {
        http_response_code(403);
        exit('Expired na ang page. Bumalik at i-refresh.');
    }
    $act = $_POST['action'] ?? '';
    $id  = (int)($_POST['id'] ?? 0);

    if ($act === 'mark_read' && $id > 0) {
        $pdo->prepare("UPDATE record_data SET is_read = 1 WHERE id = ?")->execute([$id]);
    } elseif ($act === 'mark_unread' && $id > 0) {
        $pdo->prepare("UPDATE record_data SET is_read = 0 WHERE id = ?")->execute([$id]);
    } elseif ($act === 'delete' && $id > 0) {
        $pdo->prepare("DELETE FROM record_data WHERE id = ?")->execute([$id]);
    }
    header('Location: ' . inbox_url($filter, $q));
    exit;
}

$where  = [];
$params = [];

if ($q !== '') {
    $where[] = "(r.email LIKE :q1 OR r.name LIKE :q2 OR r.subject LIKE :q3 OR r.message LIKE :q4)";
    foreach ([':q1', ':q2', ':q3', ':q4'] as $key) $params[$key] = '%' . $q . '%';
}
if ($filter === 'unread') $where[] = "r.is_read = 0";
if ($filter === 'read')   $where[] = "r.is_read = 1";

$sql = "SELECT r.*, i.name AS item_name, i.category AS item_category
        FROM record_data r
        LEFT JOIN library_items i ON i.id = r.item_id";
if ($where) $sql .= " WHERE " . implode(' AND ', $where);
$sql .= " ORDER BY r.created_at DESC LIMIT 300";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$rows = $stmt->fetchAll();

$total  = (int)$pdo->query("SELECT COUNT(*) FROM record_data")->fetchColumn();
$unread = (int)$pdo->query("SELECT COUNT(*) FROM record_data WHERE is_read = 0")->fetchColumn();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="robots" content="noindex,nofollow,noarchive">
<title>Inbox — record_data</title>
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
  .top { position: sticky; top: 0; z-index: 10; background: rgba(8,6,2,.72); border-bottom: 1px solid var(--line); -webkit-backdrop-filter: blur(16px); backdrop-filter: blur(16px); }
  .top div, main { width: 100%; max-width: 1040px; margin: 0 auto; padding-left: 1.25rem; padding-right: 1.25rem; }
  .top div { display: flex; align-items: center; justify-content: space-between; gap: .8rem; padding-top: .5rem; padding-bottom: .5rem; }
  #logo-canvas { width: 126px; }
  .top nav { display: flex; gap: .5rem; }
  .btn { display: inline-block; padding: .6rem 1rem; border-radius: 999px; font-size: .7rem; letter-spacing: .14em; text-transform: uppercase; text-decoration: none; white-space: nowrap; cursor: pointer; color: var(--bright); background: rgba(245,197,66,.07); border: 1px solid rgba(245,197,66,.3); transition: background .25s, transform .3s var(--ease); }
  .btn:hover { background: rgba(245,197,66,.2); transform: translateY(-2px); }
  .btn.gold { border-color: transparent; color: #1a1204; font-weight: 700; background: linear-gradient(100deg, var(--light), var(--mid)); }
  .btn.danger { color: #ffaaaa; border-color: rgba(255,120,120,.4); background: rgba(255,90,90,.08); }
  .btn.danger:hover { background: rgba(255,90,90,.22); }
  main { padding-top: 2rem; padding-bottom: 3rem; }
  h1 { font-size: clamp(1.7rem, 5vw, 2.5rem); font-weight: 800; letter-spacing: -.01em; }
  .subtitle { margin-top: .3rem; color: var(--muted); font-size: .92rem; }
  .stats { display: grid; grid-template-columns: repeat(3, 1fr); gap: .8rem; margin: 1.5rem 0; }
  .stat { display: block; padding: 1.1rem 1.2rem; border-radius: 20px; text-decoration: none; color: inherit; border: 1px solid var(--line); background: linear-gradient(160deg, rgba(36,27,9,.75), rgba(8,7,5,.9)); transition: transform .35s var(--ease), border-color .25s, box-shadow .25s; animation: rise .7s var(--ease) both; }
  .stat:hover { transform: translateY(-4px); border-color: rgba(245,197,66,.5); }
  .stat.active { border-color: var(--light); box-shadow: 0 0 28px rgba(245,197,66,.2); }
  .stat b { display: block; font-size: 2rem; font-weight: 800; color: var(--light); font-variant-numeric: tabular-nums; }
  .stat span { font-size: .66rem; letter-spacing: .2em; text-transform: uppercase; color: var(--muted); }
  .search { display: flex; gap: .5rem; flex-wrap: wrap; align-items: center; margin-bottom: 1.2rem; }
  .search input { flex: 1; min-width: 200px; padding: .85rem 1.2rem; font-size: 1rem; color: var(--bright); background: rgba(255,255,255,.04); border: 1px solid var(--line); border-radius: 999px; outline: none; transition: border-color .25s, box-shadow .25s; }
  .search input:focus { border-color: var(--light); box-shadow: 0 0 0 4px rgba(245,197,66,.13); }
  .list { display: grid; grid-template-columns: minmax(0, 1fr); gap: .9rem; }
  .card { position: relative; padding: 1.3rem; border-radius: 22px; border: 1px solid var(--line); background: linear-gradient(160deg, rgba(27,20,7,.86), rgba(8,7,5,.94)); transition: border-color .25s, box-shadow .25s, transform .35s var(--ease); animation: rise .7s var(--ease) var(--delay, 0s) backwards; }
  .card:hover { transform: translateY(-2px); border-color: rgba(245,197,66,.45); box-shadow: 0 18px 40px rgba(0,0,0,.45); }
  .card.unread { border-color: rgba(255,226,122,.5); background: linear-gradient(160deg, rgba(54,40,9,.9), rgba(12,10,5,.95)); }
  .head { display: flex; align-items: center; gap: .9rem; }
  .avatar { flex: none; width: 46px; height: 46px; display: flex; align-items: center; justify-content: center; border-radius: 15px; font-weight: 800; color: var(--light); background: rgba(245,197,66,.12); border: 1px solid rgba(245,197,66,.3); }
  .unread .avatar { color: #1a1204; background: linear-gradient(135deg, var(--light), var(--mid)); }
  .who { flex: 1; min-width: 0; }
  .who strong { display: block; overflow-wrap: anywhere; }
  .who a { font-size: .86rem; color: var(--main); text-decoration: none; overflow-wrap: anywhere; }
  .who a:hover { text-decoration: underline; }
  .when { align-self: flex-start; text-align: right; font-size: .72rem; color: var(--muted); }
  .new { display: inline-block; margin-bottom: .3rem; padding: .15rem .55rem; border-radius: 999px; font-size: .58rem; font-weight: 800; letter-spacing: .14em; color: #1a1204; background: var(--light); animation: pulse 2s ease-in-out infinite; }
  @keyframes pulse { 50% { box-shadow: 0 0 14px var(--light); } }
  .meta { display: flex; flex-wrap: wrap; gap: .4rem; margin: .9rem 0 .7rem; }
  .meta span { padding: .25rem .65rem; border-radius: 999px; font-size: .72rem; color: var(--muted); background: rgba(255,255,255,.05); overflow-wrap: anywhere; }
  .meta .tag { color: var(--light); background: rgba(245,197,66,.14); }
  .msg { padding: .9rem 1rem; line-height: 1.65; white-space: pre-wrap; overflow-wrap: anywhere; border-radius: 14px; background: rgba(0,0,0,.35); color: rgba(255,244,214,.88); }
  .msg.clamp { max-height: 8.2em; overflow: hidden; -webkit-mask-image: linear-gradient(#000 55%, transparent); mask-image: linear-gradient(#000 55%, transparent); }
  .more { margin-top: .4rem; background: none; border: 0; cursor: pointer; font-size: .75rem; color: var(--light); }
  .actions { display: flex; flex-wrap: wrap; gap: .5rem; margin-top: 1rem; }
  .actions .last { margin-left: auto; }
  .empty { text-align: center; padding: 4rem 1rem; color: var(--muted); border: 1px dashed var(--line); border-radius: 22px; }
  .empty b { display: block; font-size: 2.6rem; margin-bottom: .6rem; }
  dialog { margin: auto; width: min(90vw, 360px); padding: 1.8rem; text-align: center; color: var(--bright); background: #140f05; border: 1px solid rgba(245,197,66,.35); border-radius: 22px; }
  dialog[open] { animation: rise .4s var(--ease); }
  dialog::backdrop { background: rgba(0,0,0,.65); -webkit-backdrop-filter: blur(6px); backdrop-filter: blur(6px); }
  dialog p { margin: .6rem 0 1.3rem; color: var(--muted); }
  dialog .actions { justify-content: center; margin: 0; }
  @media (max-width: 600px) {
    #logo-canvas { width: 100px; }
    .btn { padding: .55rem .75rem; letter-spacing: .08em; }
    .stats { gap: .5rem; }
    .stat { padding: .8rem; }
    .stat b { font-size: 1.5rem; }
    .stat span { letter-spacing: .1em; }
    .card { padding: 1rem; }
    .head { flex-wrap: wrap; }
    .when { width: 100%; text-align: left; }
  }
  @media (prefers-reduced-motion: reduce) { *, *::before, *::after { animation: none !important; transition: none !important; } }
</style>
</head>
<body>
<canvas id="stars"></canvas>

<header class="top">
  <div>
    <a href="../index.php" aria-label="Galaxy"><canvas id="logo-canvas" width="420" height="200"></canvas></a>
    <nav>
      <a class="btn" href="../index.php">← Galaxy</a>
      <a class="btn" href="../logout.php">Logout</a>
    </nav>
  </div>
</header>

<main>
  <h1>Inbox</h1>
  <p class="subtitle">Lahat ng nag-send ng email at message</p>

  <div class="stats">
    <?php foreach (['all' => ['Total', $total], 'unread' => ['Unread', $unread], 'read' => ['Read', $total - $unread]] as $key => [$label, $n]): ?>
      <a class="stat <?= $filter === $key ? 'active' : '' ?>" href="<?= e(inbox_url($key, $q)) ?>">
        <b data-count="<?= (int)$n ?>"><?= (int)$n ?></b><span><?= $label ?></span>
      </a>
    <?php endforeach; ?>
  </div>

  <form class="search" method="get" action="inbox.php" role="search">
    <?php if ($filter !== 'all'): ?><input type="hidden" name="filter" value="<?= e($filter) ?>"><?php endif; ?>
    <input type="search" name="q" value="<?= e($q) ?>" placeholder="Search email, name, subject, message…" aria-label="Search">
    <button type="submit" class="btn gold">Search</button>
    <?php if ($q !== '' || $filter !== 'all'): ?><a class="btn" href="inbox.php">Clear</a><?php endif; ?>
  </form>

  <div class="list">
    <?php if (!$rows): ?>
      <div class="empty"><b>🌌</b><?= ($q !== '' || $filter !== 'all') ? 'Walang tumugmang record.' : 'Wala pang records.' ?></div>
    <?php else: foreach ($rows as $n => $r):
      $id    = (int)$r['id'];
      $label = trim((string)($r['name'] ?? '')) !== '' ? $r['name'] : $r['email'];
      preg_match('/./u', (string)$label, $first);
    ?>
      <article class="card <?= $r['is_read'] ? '' : 'unread' ?>" style="--delay:<?= min($n, 8) * 0.06 ?>s">
        <div class="head">
          <div class="avatar" aria-hidden="true"><?= e(strtoupper($first[0] ?? '?')) ?></div>
          <div class="who">
            <strong><?= e($label) ?></strong>
            <a href="mailto:<?= e($r['email']) ?>"><?= e($r['email']) ?></a>
          </div>
          <div class="when">
            <?php if (!$r['is_read']): ?><span class="new">NEW</span><br><?php endif; ?>
            <?= e($r['created_at']) ?>
          </div>
        </div>
        <div class="meta">
          <?php if (!empty($r['item_name'])): ?><span class="tag">◆ <?= e($r['item_name']) ?></span><?php endif; ?>
          <?php if (!empty($r['subject'])): ?><span>✉️ <?= e($r['subject']) ?></span><?php endif; ?>
          <span>🌐 <?= e($r['ip_address'] ?? '—') ?></span>
          <span>#<?= $id ?></span>
        </div>
        <div class="msg"><?= e($r['message']) ?></div>
        <div class="actions">
          <a class="btn gold" href="mailto:<?= e($r['email']) ?>">Reply</a>
          <button type="button" class="btn copy" data-email="<?= e($r['email']) ?>">Copy email</button>
          <form method="post" action="<?= e(inbox_url($filter, $q)) ?>">
            <input type="hidden" name="csrf" value="<?= e($csrf) ?>">
            <input type="hidden" name="action" value="<?= $r['is_read'] ? 'mark_unread' : 'mark_read' ?>">
            <input type="hidden" name="id" value="<?= $id ?>">
            <button class="btn" type="submit"><?= $r['is_read'] ? '↺ Mark unread' : '✓ Mark read' ?></button>
          </form>
          <form method="post" action="<?= e(inbox_url($filter, $q)) ?>" class="delete last" data-id="<?= $id ?>">
            <input type="hidden" name="csrf" value="<?= e($csrf) ?>">
            <input type="hidden" name="action" value="delete">
            <input type="hidden" name="id" value="<?= $id ?>">
            <button class="btn danger" type="submit">Delete</button>
          </form>
        </div>
      </article>
    <?php endforeach; endif; ?>
  </div>
</main>

<dialog id="confirm">
  <h2>Burahin?</h2>
  <p id="confirmText"></p>
  <div class="actions">
    <button type="button" class="btn" id="no">Cancel</button>
    <button type="button" class="btn danger" id="yes">Delete</button>
  </div>
</dialog>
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
  // confirm bago mag-delete
  const dlg = document.getElementById('confirm');
  let pending = null;
  document.querySelectorAll('form.delete').forEach(form => form.addEventListener('submit', ev => {
    const text = 'Permanenteng mabubura ang message #' + form.dataset.id + '.';
    if (!dlg.showModal) { if (!confirm(text)) ev.preventDefault(); return; }
    ev.preventDefault();
    pending = form;
    document.getElementById('confirmText').textContent = text;
    dlg.showModal();
  }));
  document.getElementById('no').addEventListener('click', () => dlg.close());
  document.getElementById('yes').addEventListener('click', () => { dlg.close(); if (pending) pending.submit(); });

  // copy email (gumagana lang ang clipboard sa https o localhost)
  document.querySelectorAll('.copy').forEach(btn => {
    if (!navigator.clipboard) { btn.hidden = true; return; }
    btn.addEventListener('click', async () => {
      try { await navigator.clipboard.writeText(btn.dataset.email); btn.textContent = '✓ Copied'; }
      catch (err) { btn.textContent = 'Hindi na-copy'; }
      setTimeout(() => btn.textContent = 'Copy email', 1600);
    });
  });

  // mahahabang message
  document.querySelectorAll('.msg').forEach(msg => {
    if (msg.scrollHeight < 200) return;
    msg.classList.add('clamp');
    const more = document.createElement('button');
    more.type = 'button'; more.className = 'more'; more.textContent = 'Show more';
    more.addEventListener('click', () => { more.textContent = msg.classList.toggle('clamp') ? 'Show more' : 'Show less'; });
    msg.after(more);
  });

  // count-up ng stats
  if (!matchMedia('(prefers-reduced-motion: reduce)').matches) {
    document.querySelectorAll('[data-count]').forEach(el => {
      const end = +el.dataset.count, t0 = performance.now();
      const step = now => { const p = Math.min(1, (now - t0) / 900); el.textContent = Math.round(end * (1 - Math.pow(1 - p, 3))); if (p < 1) requestAnimationFrame(step); };
      requestAnimationFrame(step);
    });
  }
</script>
<script src="../logo.js?v=5"></script>
</body>
</html>