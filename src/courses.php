<?php
require 'config.php';
$pdo = db();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $a = $_POST['action'] ?? '';
    $id = (int)($_POST['id'] ?? 0);
    if ($a === 'save') {
        $code = trim($_POST['code'] ?? ''); $name = trim($_POST['name'] ?? '');
        $lect = trim($_POST['lecturer'] ?? '');
        $color = preg_match('/^#[0-9a-fA-F]{6}$/', $_POST['color'] ?? '') ? $_POST['color'] : '#4f46e5';
        if ($code === '' || $name === '') { flash('Kode dan nama wajib diisi.'); }
        elseif ($id) { $pdo->prepare("UPDATE courses SET code=?,name=?,lecturer=?,color=? WHERE id=?")->execute([$code, $name, $lect, $color, $id]); flash('Mata kuliah diperbarui.'); }
        else { $pdo->prepare("INSERT INTO courses (code,name,lecturer,color) VALUES (?,?,?,?)")->execute([$code, $name, $lect, $color]); flash('Mata kuliah ditambahkan.'); }
    } elseif ($a === 'delete' && $id) {
        $pdo->prepare("DELETE FROM courses WHERE id=?")->execute([$id]);
        flash('Mata kuliah dihapus (tugas terkait menjadi tanpa kategori).');
    }
    header('Location: courses.php'); exit;
}

$edit = null;
if (!empty($_GET['edit'])) { $s = $pdo->prepare("SELECT * FROM courses WHERE id=?"); $s->execute([(int)$_GET['edit']]); $edit = $s->fetch() ?: null; }
$list = $pdo->query("SELECT c.*, COUNT(t.id) total, SUM(t.status='selesai') selesai FROM courses c LEFT JOIN tasks t ON t.course_id=c.id GROUP BY c.id ORDER BY c.name")->fetchAll();

layout_start('Mata Kuliah', 'courses.php');
?>
<h1>Kategori Mata Kuliah</h1><p class="sub">Kelompokkan tugas berdasarkan mata kuliah.</p>
<div class="grid g2">
<div class="card"><h2><?= $edit ? 'Edit mata kuliah' : 'Tambah mata kuliah' ?></h2>
<form class="f" method="post">
  <input type="hidden" name="action" value="save"><input type="hidden" name="id" value="<?= $edit['id'] ?? 0 ?>">
  <div class="row"><div><label>Kode</label><input name="code" required maxlength="20" value="<?= e($edit['code'] ?? '') ?>"></div>
  <div><label>Warna</label><input type="color" name="color" value="<?= e($edit['color'] ?? '#4f46e5') ?>" style="height:40px;padding:2px"></div></div>
  <label>Nama mata kuliah</label><input name="name" required maxlength="120" value="<?= e($edit['name'] ?? '') ?>">
  <label>Dosen</label><input name="lecturer" maxlength="120" value="<?= e($edit['lecturer'] ?? '') ?>">
  <p style="margin-top:16px"><button class="btn" type="submit">Simpan</button> <?php if ($edit): ?><a class="btn ghost" href="courses.php">Batal</a><?php endif; ?></p>
</form></div>
<div class="card tbl"><h2>Daftar mata kuliah</h2>
<table><tr><th>Mata kuliah</th><th>Tugas</th><th>Aksi</th></tr>
<?php foreach ($list as $c): ?>
<tr><td><span class="dot" style="background:<?= e($c['color']) ?>"></span><strong><?= e($c['name']) ?></strong><br><span class="pri"><?= e($c['code']) ?> &middot; <?= e($c['lecturer']) ?></span></td>
<td><?= (int)$c['selesai'] ?>/<?= (int)$c['total'] ?> selesai</td>
<td><a class="btn sm ghost" href="?edit=<?= $c['id'] ?>">Edit</a>
<form method="post" class="inline" onsubmit="return confirm('Hapus mata kuliah ini?')"><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?= $c['id'] ?>"><button class="btn sm danger">Hapus</button></form></td></tr>
<?php endforeach; ?></table></div>
</div>
<?php layout_end();
