<?php
require 'config.php';
$pdo = db();
$sum = array_map('intval', $pdo->query("SELECT COUNT(*) total, SUM(status='selesai') selesai, SUM(status<>'selesai') belum,
  SUM(status<>'selesai' AND deadline<NOW()) terlambat FROM tasks")->fetch());
$pct = $sum['total'] ? round($sum['selesai'] / $sum['total'] * 100) : 0;

$per = $pdo->query("SELECT COALESCE(c.name,'Tanpa kategori') name, COALESCE(c.color,'#999999') color, COUNT(t.id) total,
  SUM(t.status='selesai') selesai, SUM(t.status<>'selesai') belum FROM tasks t LEFT JOIN courses c ON c.id=t.course_id
  GROUP BY c.id, c.name, c.color ORDER BY name")->fetchAll();
$done = $pdo->query("SELECT t.*, c.name cname FROM tasks t LEFT JOIN courses c ON c.id=t.course_id WHERE t.status='selesai' ORDER BY t.completed_at DESC")->fetchAll();
$todo = $pdo->query("SELECT t.*, c.name cname FROM tasks t LEFT JOIN courses c ON c.id=t.course_id WHERE t.status<>'selesai' ORDER BY t.deadline")->fetchAll();

layout_start('Rekap Tugas', 'report.php');
?>
<h1>Rekap Tugas</h1><p class="sub">Ringkasan tugas yang sudah dan belum selesai.</p>
<div class="grid g4" style="margin-bottom:18px">
  <div class="stat"><b><?= $sum['total'] ?></b><small>Total</small></div>
  <div class="stat"><b style="color:var(--ok)"><?= $sum['selesai'] ?></b><small>Selesai</small></div>
  <div class="stat"><b style="color:var(--soon)"><?= $sum['belum'] ?></b><small>Belum selesai</small></div>
  <div class="stat"><b style="color:var(--late)"><?= $sum['terlambat'] ?></b><small>Terlambat</small></div>
</div>
<div class="card"><h2>Tingkat penyelesaian: <?= $pct ?>%</h2><div class="bar-wrap"><div class="bar-fill" style="width:<?= $pct ?>%"></div></div></div>

<div class="card tbl"><h2>Per mata kuliah</h2>
<table><tr><th>Mata kuliah</th><th>Selesai</th><th>Belum</th><th style="width:35%">Progres</th></tr>
<?php foreach ($per as $p): $pp = $p['total'] ? round($p['selesai'] / $p['total'] * 100) : 0; ?>
<tr><td><span class="dot" style="background:<?= e($p['color']) ?>"></span><?= e($p['name']) ?></td><td><?= (int)$p['selesai'] ?></td><td><?= (int)$p['belum'] ?></td>
<td><div class="bar-wrap"><div class="bar-fill" style="width:<?= $pp ?>%"></div></div></td></tr>
<?php endforeach; ?></table></div>

<div class="grid g2">
<div class="card"><h2>✅ Sudah selesai (<?= count($done) ?>)</h2>
<?php if (!$done): ?><p class="empty">Belum ada.</p><?php endif; ?>
<?php foreach ($done as $t): ?><p style="margin:0 0 8px"><strong><?= e($t['title']) ?></strong><br><span class="pri"><?= e($t['cname'] ?? '-') ?> &middot; selesai <?= $t['completed_at'] ? fmt_date($t['completed_at']) : '-' ?></span></p><?php endforeach; ?></div>
<div class="card"><h2>⏳ Belum selesai (<?= count($todo) ?>)</h2>
<?php if (!$todo): ?><p class="empty">Semua beres!</p><?php endif; ?>
<?php foreach ($todo as $t): [$lbl, $cls] = deadline_info($t['deadline'], $t['status']); ?><p style="margin:0 0 8px"><strong><?= e($t['title']) ?></strong><br><span class="pri"><?= e($t['cname'] ?? '-') ?> &middot; <?= fmt_date($t['deadline']) ?></span> <span class="dl <?= $cls ?>"><?= $lbl ?></span></p><?php endforeach; ?></div>
</div>
<?php layout_end();
