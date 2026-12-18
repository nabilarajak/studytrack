<?php
require 'config.php';
$pdo = db();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int)($_POST['id'] ?? 0);
    if (($_POST['action'] ?? '') === 'save') {
        $day = (int)$_POST['day'];
        if ((int)$_POST['course_id'] && isset(DAYS[$day]) && $_POST['start_time'] && $_POST['end_time'] && $_POST['end_time'] > $_POST['start_time']) {
            $pdo->prepare("INSERT INTO schedules (course_id,day,start_time,end_time,room) VALUES (?,?,?,?,?)")
                ->execute([(int)$_POST['course_id'], $day, $_POST['start_time'], $_POST['end_time'], trim($_POST['room'] ?? '')]);
            flash('Jadwal ditambahkan.');
        } else flash('Data jadwal tidak valid (jam selesai harus setelah jam mulai).');
    } elseif (($_POST['action'] ?? '') === 'delete' && $id) {
        $pdo->prepare("DELETE FROM schedules WHERE id=?")->execute([$id]); flash('Jadwal dihapus.');
    }
    header('Location: schedule.php'); exit;
}

$courses = $pdo->query("SELECT id,name FROM courses ORDER BY name")->fetchAll();
$rows = $pdo->query("SELECT s.*, c.name, c.color FROM schedules s JOIN courses c ON c.id=s.course_id ORDER BY s.day, s.start_time")->fetchAll();
$by = []; foreach ($rows as $r) $by[$r['day']][] = $r;

layout_start('Jadwal Kuliah', 'schedule.php');
?>
<h1>Jadwal Kuliah</h1><p class="sub">Jadwal mingguan perkuliahan.</p>
<div class="grid g2">
<div class="card"><h2>Tambah jadwal</h2>
<form class="f" method="post"><input type="hidden" name="action" value="save">
  <label>Mata kuliah</label><select name="course_id" required><option value="">Pilih…</option>
  <?php foreach ($courses as $c): ?><option value="<?= $c['id'] ?>"><?= e($c['name']) ?></option><?php endforeach; ?></select>
  <label>Hari</label><select name="day"><?php foreach (DAYS as $k => $v): ?><option value="<?= $k ?>"><?= $v ?></option><?php endforeach; ?></select>
  <div class="row"><div><label>Mulai</label><input type="time" name="start_time" required></div><div><label>Selesai</label><input type="time" name="end_time" required></div></div>
  <label>Ruangan</label><input name="room" maxlength="60">
  <p style="margin-top:16px"><button class="btn">Simpan</button></p>
</form></div>
<div class="card"><h2>Jadwal mingguan</h2>
<?php foreach (DAYS as $k => $name): if (empty($by[$k])) continue; ?>
  <p style="margin:10px 0 4px"><strong<?= $k === (int)date('N') ? ' style="color:var(--accent)"' : '' ?>><?= $name ?><?= $k === (int)date('N') ? ' (hari ini)' : '' ?></strong></p>
  <?php foreach ($by[$k] as $s): ?>
    <div style="display:flex;justify-content:space-between;gap:8px;padding:4px 0;border-bottom:1px solid var(--line)">
      <span><span class="dot" style="background:<?= e($s['color']) ?>"></span><?= e($s['name']) ?> <span class="pri">&middot; <?= substr($s['start_time'], 0, 5) ?>–<?= substr($s['end_time'], 0, 5) ?> &middot; <?= e($s['room']) ?></span></span>
      <form method="post" class="inline" onsubmit="return confirm('Hapus jadwal?')"><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?= $s['id'] ?>"><button class="btn sm danger">×</button></form>
    </div>
  <?php endforeach; endforeach; if (!$rows): ?><p class="empty">Belum ada jadwal.</p><?php endif; ?>
</div></div>
<?php layout_end();
