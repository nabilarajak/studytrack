<?php
require 'config.php';
$pdo = db();
$id = (int)($_GET['id'] ?? 0);
$t = ['course_id' => '', 'title' => '', 'description' => '', 'deadline' => date('Y-m-d\TH:i', strtotime('+3 days 23:59')), 'priority' => 'sedang', 'status' => 'belum'];
if ($id) {
    $st = $pdo->prepare("SELECT * FROM tasks WHERE id=?"); $st->execute([$id]);
    $row = $st->fetch();
    if (!$row) { flash('Tugas tidak ditemukan.'); header('Location: tasks.php'); exit; }
    $t = $row; $t['deadline'] = date('Y-m-d\TH:i', strtotime($row['deadline']));
}
$courses = $pdo->query("SELECT id, name FROM courses ORDER BY name")->fetchAll();

layout_start($id ? 'Edit Tugas' : 'Tambah Tugas', 'tasks.php');
?>
<h1><?= $id ? 'Edit Tugas' : 'Tambah Tugas' ?></h1><p class="sub">Isi detail tugas dan tenggat waktunya.</p>
<div class="card" style="max-width:640px">
<form class="f" method="post" action="task_action.php">
  <input type="hidden" name="action" value="save"><input type="hidden" name="id" value="<?= $id ?>">
  <label>Judul tugas</label><input name="title" required maxlength="160" value="<?= e($t['title']) ?>">
  <label>Deskripsi</label><textarea name="description"><?= e($t['description']) ?></textarea>
  <div class="row">
    <div><label>Mata kuliah (kategori)</label>
      <select name="course_id"><option value="">— Tanpa kategori —</option>
      <?php foreach ($courses as $c): ?><option value="<?= $c['id'] ?>" <?= $t['course_id'] == $c['id'] ? 'selected' : '' ?>><?= e($c['name']) ?></option><?php endforeach; ?></select></div>
    <div><label>Deadline</label><input type="datetime-local" name="deadline" required value="<?= e($t['deadline']) ?>"></div>
  </div>
  <div class="row">
    <div><label>Prioritas</label><select name="priority">
      <?php foreach (['rendah','sedang','tinggi'] as $p): ?><option value="<?= $p ?>" <?= $t['priority'] === $p ? 'selected' : '' ?>><?= ucfirst($p) ?></option><?php endforeach; ?></select></div>
    <div><label>Status</label><select name="status">
      <?php foreach (STATUS_LABEL as $k => $v): ?><option value="<?= $k ?>" <?= $t['status'] === $k ? 'selected' : '' ?>><?= $v ?></option><?php endforeach; ?></select></div>
  </div>
  <p style="margin-top:18px"><button class="btn" type="submit">Simpan</button> <a class="btn ghost" href="tasks.php">Batal</a></p>
</form></div>
<?php layout_end();
