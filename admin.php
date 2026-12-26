<?php
require __DIR__ . '/config.php';

$rows = $pdo->query(
    "SELECT r.*, i.name AS item_name
     FROM record_data r
     LEFT JOIN library_items i ON i.id = r.item_id
     ORDER BY r.created_at DESC
     LIMIT 200"
)->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>record_data — Inbox</title>
<style>
  body { background:#08081a; color:#e8e0ff; font-family:system-ui,sans-serif; margin:0; padding:2rem; }
  h1 { font-size:1.4rem; letter-spacing:.1em; text-transform:uppercase; color:#b09aff; }
  table { width:100%; border-collapse:collapse; margin-top:1.5rem; font-size:.9rem; }
  th, td { padding:.75rem .8rem; border-bottom:1px solid rgba(150,120,255,.2); text-align:left; vertical-align:top; }
  th { font-size:.7rem; letter-spacing:.2em; text-transform:uppercase; color:#b09aff; }
  tr:hover td { background:rgba(150,120,255,.06); }
  .email { color:#9fd8ff; }
  .msg { color:rgba(230,220,255,.85); max-width:420px; }
  .meta { color:rgba(180,160,255,.5); font-size:.75rem; white-space:nowrap; }
</style>
</head>
<body>
  <h1>📥 record_data — Emails &amp; Messages</h1>
  <p class="meta">Total: <?= count($rows) ?> rows</p>

  <table>
    <thead>
      <tr>
        <th>#</th><th>Email</th><th>Name</th><th>Subject</th>
        <th>Message</th><th>Item</th><th>IP</th><th>When</th>
      </tr>
    </thead>
    <tbody>
    <?php if (!$rows): ?>
      <tr><td colspan="8" style="text-align:center;padding:2rem;color:rgba(180,160,255,.5)">
        No messages yet.
      </td></tr>
    <?php else: foreach ($rows as $r): ?>
      <tr>
        <td><?= (int)$r['id'] ?></td>
        <td class="email"><?= htmlspecialchars((string)$r['email']) ?></td>
        <td><?= htmlspecialchars((string)($r['name'] ?? '—')) ?></td>
        <td><?= htmlspecialchars((string)($r['subject'] ?? '—')) ?></td>
        <td class="msg"><?= nl2br(htmlspecialchars((string)$r['message'])) ?></td>
        <td><?= htmlspecialchars((string)($r['item_name'] ?? '—')) ?></td>
        <td class="meta"><?= htmlspecialchars((string)($r['ip_address'] ?? '—')) ?></td>
        <td class="meta"><?= htmlspecialchars((string)$r['created_at']) ?></td>
      </tr>
    <?php endforeach; endif; ?>
    </tbody>
  </table>
</body>
</html>