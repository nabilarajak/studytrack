<?php
require 'config.php';
$pdo = db();
$tot = $pdo->query("SELECT COUNT(*) total,
  SUM(status='selesai') selesai,
  SUM(status='dikerjakan') dikerjakan,
  SUM(status='belum') belum,
  SUM(status<>'selesai' AND deadline < NOW()) terlambat FROM tasks")->fetch();
$tot = array_map('intval', $tot);

$reminders = $pdo->query("SELECT t.*, c.name cname, c.color FROM tasks t LEFT JOIN courses c ON c.id=t.course_id
  WHERE t.status<>'selesai' AND t.deadline < DATE_ADD(NOW(), INTERVAL 3 DAY) ORDER BY t.deadline")->fetchAll();

$upcoming = $pdo->query("SELECT t.*, c.name cname, c.color FROM tasks t LEFT JOIN courses c ON c.id=t.course_id
  WHERE t.status<>'selesai' ORDER BY t.deadline LIMIT 5")->fetchAll();

$today = (int)date('N');
$sched = $pdo->prepare("SELECT s.*, c.name, c.color FROM schedules s JOIN courses c ON c.id=s.course_id WHERE s.day=? ORDER BY s.start_time");
$sched->execute([$today]);
$sched = $sched->fetchAll();

$pct = $tot['total'] ? round($tot['selesai'] / $tot['total'] * 100) : 0;

layout_start('Dashboard', 'index.php');
?>
<div class="head"><div><h1>Halo, selamat belajar!</h1><p class="sub" style="margin:0"><?= DAYS[$today] ?>, <?= date('j M Y') ?></p></div>
<a class="btn" href="task_form.php">+ Tambah Tugas</a></div>

<div class="grid g4" style="margin-bottom:18px">
  <div class="stat"><b><?= $tot['total'] ?></b><small>Total tugas</small></div>
  <div class="stat"><b style="color:var(--ok)"><?= $tot['selesai'] ?></b><small>Selesai</small></div>
  <div class="stat"><b style="color:var(--soon)"><?= $tot['belum'] + $tot['dikerjakan'] ?></b><small>Belum selesai</small></div>
  <div class="stat"><b style="color:var(--late)"><?= $tot['terlambat'] ?></b><small>Terlambat</small></div>
</div>

<div class="card"><h2>Progres keseluruhan: <?= $pct ?>%</h2>
<div class="bar-wrap"><div class="bar-fill" style="width:<?= $pct ?>%"></div></div></div>

<div class="card"><h2>🔔 Pengingat Deadline</h2>
<?php if (!$reminders): ?><p class="empty">Tidak ada deadline mendesak dalam 3 hari ke depan. 🎉</p>
<?php else: foreach ($reminders as $t): [$lbl, $cls] = deadline_info($t['deadline'], $t['status']); ?>
  <div class="alert <?= $cls === 'late' || $cls === 'urgent' ? '' : 'soon' ?>">
    <strong><?= e($t['title']) ?></strong> <span class="pri">(<?= e($t['cname'] ?? 'Tanpa kategori') ?>)</span><br>
    <span class="dl <?= $cls ?>"><?= $lbl ?></span> &middot; <?= fmt_date($t['deadline']) ?>
    <a class="btn sm" style="float:right" href="task_form.php?id=<?= $t['id'] ?>">Edit</a>
  </div>
<?php endforeach; endif; ?></div>

<div class="grid g2">
  <div class="card"><h2>Tugas terdekat</h2>
  <?php if (!$upcoming): ?><p class="empty">Semua tugas selesai.</p><?php endif; ?>
  <?php foreach ($upcoming as $t): [$lbl, $cls] = deadline_info($t['deadline'], $t['status']); ?>
    <p style="margin:0 0 10px"><span class="dot" style="background:<?= e($t['color'] ?? '#999') ?>"></span><strong><?= e($t['title']) ?></strong><br>
    <span class="dl <?= $cls ?>"><?= $lbl ?></span> <span class="pri">&middot; <?= fmt_date($t['deadline']) ?></span></p>
  <?php endforeach; ?></div>
  <div class="card"><h2>Kuliah hari ini</h2>
  <?php if (!$sched): ?><p class="empty">Tidak ada jadwal kuliah hari ini.</p><?php endif; ?>
  <?php foreach ($sched as $s): ?>
    <p style="margin:0 0 10px"><span class="dot" style="background:<?= e($s['color']) ?>"></span><strong><?= e($s['name']) ?></strong><br>
    <span class="pri"><?= substr($s['start_time'], 0, 5) ?>–<?= substr($s['end_time'], 0, 5) ?> &middot; <?= e($s['room']) ?></span></p>
  <?php endforeach; ?></div>
</div>
<?php layout_end();
