<?php
require 'config.php';
$pdo = db();
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: tasks.php'); exit; }

$action = $_POST['action'] ?? '';
$id = (int)($_POST['id'] ?? 0);

if ($action === 'save') {
    $title = trim($_POST['title'] ?? '');
    $deadline = str_replace('T', ' ', $_POST['deadline'] ?? '');
    $status = isset(STATUS_LABEL[$_POST['status'] ?? '']) ? $_POST['status'] : 'belum';
    $priority = in_array($_POST['priority'] ?? '', ['rendah', 'sedang', 'tinggi'], true) ? $_POST['priority'] : 'sedang';
    $course = (int)($_POST['course_id'] ?? 0) ?: null;
    if ($title === '' || !strtotime($deadline)) { flash('Judul dan deadline wajib diisi dengan benar.'); header('Location: ' . ($id ? "task_form.php?id=$id" : 'task_form.php')); exit; }
    $completed = $status === 'selesai' ? date('Y-m-d H:i:s') : null;
    if ($id) {
        $pdo->prepare("UPDATE tasks SET course_id=?, title=?, description=?, deadline=?, priority=?, status=?,
            completed_at = IF(?='selesai', COALESCE(completed_at, ?), NULL) WHERE id=?")
            ->execute([$course, $title, $_POST['description'] ?? '', $deadline, $priority, $status, $status, $completed, $id]);
        flash('Tugas berhasil diperbarui.');
    } else {
        $pdo->prepare("INSERT INTO tasks (course_id,title,description,deadline,priority,status,completed_at) VALUES (?,?,?,?,?,?,?)")
            ->execute([$course, $title, $_POST['description'] ?? '', $deadline, $priority, $status, $completed]);
        flash('Tugas baru ditambahkan.');
    }
} elseif ($action === 'status' && $id) {
    $status = isset(STATUS_LABEL[$_POST['status'] ?? '']) ? $_POST['status'] : 'belum';
    $pdo->prepare("UPDATE tasks SET status=?, completed_at = IF(?='selesai', COALESCE(completed_at, NOW()), NULL) WHERE id=?")
        ->execute([$status, $status, $id]);
    flash('Status tugas diubah.');
} elseif ($action === 'delete' && $id) {
    $pdo->prepare("DELETE FROM tasks WHERE id=?")->execute([$id]);
    flash('Tugas dihapus.');
}
header('Location: tasks.php');
