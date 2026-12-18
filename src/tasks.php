<?php
require 'config.php';
$pdo = db();

$where = []; $args = [];
if (!empty($_GET['course'])) { $where[] = 't.course_id = ?'; $args[] = (int)$_GET['course']; }
if (!empty($_GET['status']) && isset(STATUS_LABEL[$_GET['status']])) { $where[] = 't.status = ?'; $args[] = $_GET['status']; }
if (!empty($_GET['q'])) { $where[] = 't.title LIKE ?'; $args[] = '%' . $_GET['q'] . '%'; }
$sql = "SELECT t.*, c.name cname, c.color FROM tasks t LEFT JOIN courses c ON c.id=t.course_id"
     . ($where ? ' WHERE ' . implode(' AND ', $where) : '')
     . " ORDER BY (t.status='selesai'), t.deadline";
$st = $pdo->prepare($sql); $st->execute($args);
$tasks = $st->fetchAll();
$courses = $pdo->query("SELECT id, name FROM courses ORDER BY name")->fetchAll();

layout_start('Tugas', 'tasks.php');
?>
<div class="head"><div><h1>Daftar Tugas</h1><p class="sub" style="margin:0"><?= count($tasks) ?> tugas ditampilkan</p></div>
<a class="btn" href="task_form.php">+ Tambah Tugas</a></div>

<form class="filters" method="get">
  <input type="search" name="q" placeholder="Cari judul…" value="<?= e($_GET['q'] ?? '') ?>">
  <select name="course"><option value="">Semua mata kuliah</option>
    <?php foreach ($courses as $c): ?><option value="<?= $c['id'] ?>" <?= ($_GET['course'] ?? '') == $c['id'] ? 'selected' : '' ?>><?= e($c['name']) ?></option><?php endforeach; ?></select>
  <select name="status"><option value="">Semua status</option>
    <?php foreach (STATUS_LABEL as $k => $v): ?><option value="<?= $k ?>" <?= ($_GET['status'] ?? '') === $k ? 'selected' : '' ?>><?= $v ?></option><?php endforeach; ?></select>
  <button class="btn" type="submit">Filter</button>
  <a class="btn ghost" href="tasks.php">Reset</a>
</form>

<div class="card tbl">
<table>
<tr><th>Tugas</th><th>Mata kuliah</th><th>Deadline</th><th>Status</th><th>Aksi</th></tr>
<?php if (!$tasks): ?><tr><td colspan="5" class="empty">Belum ada tugas.</td></tr><?php endif; ?>
<?php foreach ($tasks as $t): [$lbl, $cls] = deadline_info($t['deadline'], $t['status']); ?>
<tr>
  <td><strong><?= e($t['title']) ?></strong><br><span class="pri">Prioritas <?= e($t['priority']) ?></span></td>
  <td><span class="dot" style="background:<?= e($t['color'] ?? '#999') ?>"></span><?= e($t['cname'] ?? '-') ?></td>
  <td><?= fmt_date($t['deadline']) ?><br><span class="dl <?= $cls ?>"><?= $lbl ?></span></td>
  <td>
    <form method="post" action="task_action.php" class="inline">
      <input type="hidden" name="action" value="status"><input type="hidden" name="id" value="<?= $t['id'] ?>">
      <select name="status" onchange="this.form.submit()" style="width:auto">
        <?php foreach (STATUS_LABEL as $k => $v): ?><option value="<?= $k ?>" <?= $t['status'] === $k ? 'selected' : '' ?>><?= $v ?></option><?php endforeach; ?>
      </select>
    </form>
  </td>
  <td>
    <a class="btn sm ghost" href="task_form.php?id=<?= $t['id'] ?>">Edit</a>
    <form method="post" action="task_action.php" class="inline" onsubmit="return confirm('Hapus tugas ini?')">
      <input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?= $t['id'] ?>">
      <button class="btn sm danger" type="submit">Hapus</button>
    </form>
  </td>
</tr>
<?php endforeach; ?>
</table></div>
<?php layout_end();
