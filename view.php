<?php
require __DIR__ . '/config.php';

// Kunin lahat ng records, pinaka-bago sa taas
$rows = $pdo->query(
    "SELECT r.*, i.name AS item_name, i.category AS item_category
     FROM record_data r
     LEFT JOIN library_items i ON i.id = r.item_id
     ORDER BY r.created_at DESC
     LIMIT 500"
)->fetchAll();

$total = count($rows);

function e($v): string {
    return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="robots" content="noindex,nofollow">
<title>📥 record_data — All Messages</title>
<style>
  * { box-sizing: border-box; }
  body {
    margin: 0; padding: 2rem;
    background: #050510;
    color: #e8e0ff;
    font-family: system-ui, -apple-system, sans-serif;
    min-height: 100vh;
  }
  .wrap { max-width: 1100px; margin: 0 auto; }
  h1 {
    font-size: 1.4rem; letter-spacing: .08em; margin: 0 0 .25rem;
    background: linear-gradient(90deg, #c8b6ff, #9d7bff, #6b8cff);
    -webkit-background-clip: text; background-clip: text; color: transparent;
  }
  .sub { font-size: .75rem; letter-spacing: .2em; text-transform: uppercase; color: rgba(150,120,255,.7); margin-bottom: 1.5rem; }

  table {
    width: 100%; border-collapse: collapse;
    background: rgba(10,10,30,.6);
    border: 1px solid rgba(150,120,255,.25);
    border-radius: 12px;
    overflow: hidden;
    font-size: .9rem;
  }
  th, td {
    padding: .8rem .9rem;
    text-align: left;
    vertical-align: top;
    border-bottom: 1px solid rgba(150,120,255,.15);
  }
  th {
    font-size: .7rem; letter-spacing: .2em; text-transform: uppercase;
    color: #b09aff; background: rgba(150,120,255,.08);
  }
  tr:last-child td { border-bottom: none; }
  tr:hover td { background: rgba(150,120,255,.06); }

  .email { color: #9fd8ff; font-weight: 600; word-break: break-all; }
  .msg   { color: rgba(230,220,255,.85); max-width: 380px; word-break: break-word; }
  .meta  { color: rgba(180,160,255,.55); font-size: .78rem; white-space: nowrap; }
  .tag {
    display: inline-block; padding: .15rem .55rem; border-radius: 999px;
    background: rgba(150,120,255,.15); color: #b09aff; font-size: .72rem;
  }
  .empty {
    text-align: center; padding: 3rem 1rem;
    color: rgba(180,160,255,.5);
  }
  .count {
    display: inline-block; padding: .35rem .8rem; border-radius: 999px;
    border: 1px solid rgba(150,120,255,.35); background: rgba(150,120,255,.08);
    font-size: .75rem; letter-spacing: .1em; text-transform: uppercase;
    color: #c8b6ff; margin-bottom: 1rem;
  }
</style>
</head>
<body>
<div class="wrap">
  <h1>📥 record_data — Lahat ng Nag-send</h1>
  <div class="sub">Real-time view ng emails at messages</div>
  <!-- <div class="count">Total: <?= $total ?> records</div> -->

  <?php if (!$rows): ?>
    <div class="empty">Wala pang records. Mag-send muna sa index.php.</div>
  <?php else: ?>
    <table>
      <thead>
        <tr>
          <th>#</th>
          <th>Email</th>
          <th>Name</th>
          <th>Message</th>
          <th>Item</th>
          <th>When</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($rows as $r): ?>
          <tr>
            <td class="meta"><?= (int)$r['id'] ?></td>
            <td class="email"><?= e($r['email']) ?></td>
            <td><?= e($r['name'] ?? '—') ?></td>
            <td class="msg"><?= nl2br(e($r['message'])) ?></td>
            <td>
              <?php if (!empty($r['item_name'])): ?>
                <span class="tag"><?= e($r['item_name']) ?></span>
              <?php else: ?>
                <span class="meta">—</span>
              <?php endif; ?>
            </td>
            <td class="meta"><?= e($r['created_at']) ?></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>

    <div class="count">Total: <?= $total ?> records</div>
  <?php endif; ?>
</div>
</body>
</html>