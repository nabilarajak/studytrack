<?php
date_default_timezone_set('Asia/Makassar');

function db(): PDO {
    static $pdo = null;
    if ($pdo) return $pdo;
    $host = getenv('DB_HOST') ?: 'db';
    $name = getenv('DB_NAME') ?: 'studytrack';
    $user = getenv('DB_USER') ?: 'studytrack';
    $pass = getenv('DB_PASS') ?: 'studytrack123';
    for ($i = 0; $i < 15; $i++) {
        try {
            $pdo = new PDO("mysql:host=$host;dbname=$name;charset=utf8mb4", $user, $pass, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            ]);
            $pdo->exec("SET time_zone = '+08:00'");
            return $pdo;
        } catch (PDOException $e) {
            sleep(2);
        }
    }
    die('Tidak dapat terhubung ke database.');
}

function e($s): string { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }

function fmt_date(string $dt): string {
    $bln = ['', 'Jan','Feb','Mar','Apr','Mei','Jun','Jul','Agu','Sep','Okt','Nov','Des'];
    $t = strtotime($dt);
    return date('j', $t) . ' ' . $bln[(int)date('n', $t)] . ' ' . date('Y, H:i', $t);
}

function deadline_info(string $deadline, string $status): array {
    if ($status === 'selesai') return ['Selesai', 'ok'];
    $diff = strtotime($deadline) - time();
    if ($diff < 0) {
        $d = (int)ceil(abs($diff) / 86400);
        return ["Terlambat $d hari", 'late'];
    }
    if ($diff < 86400) return ['Kurang dari 24 jam!', 'urgent'];
    if ($diff < 3 * 86400) return [(int)floor($diff / 86400) . ' hari lagi', 'soon'];
    return [(int)floor($diff / 86400) . ' hari lagi', 'normal'];
}

const STATUS_LABEL = ['belum' => 'Belum dikerjakan', 'dikerjakan' => 'Sedang dikerjakan', 'selesai' => 'Selesai'];
const DAYS = [1 => 'Senin', 2 => 'Selasa', 3 => 'Rabu', 4 => 'Kamis', 5 => 'Jumat', 6 => 'Sabtu', 7 => 'Minggu'];

function flash(?string $msg = null) {
    session_status() === PHP_SESSION_NONE && session_start();
    if ($msg !== null) { $_SESSION['flash'] = $msg; return; }
    $m = $_SESSION['flash'] ?? null; unset($_SESSION['flash']); return $m;
}

function layout_start(string $title, string $active): void {
    $f = flash();
    $nav = ['index.php' => 'Dashboard', 'tasks.php' => 'Tugas', 'courses.php' => 'Mata Kuliah', 'schedule.php' => 'Jadwal', 'report.php' => 'Rekap'];
    echo '<!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">';
    echo '<title>' . e($title) . ' | StudyTrack</title><link rel="stylesheet" href="assets/style.css"></head><body>';
    echo '<header class="top"><div class="wrap bar"><a class="brand" href="index.php">Study<span>Track</span></a><nav>';
    foreach ($nav as $href => $label) {
        echo '<a href="' . $href . '"' . ($active === $href ? ' class="on"' : '') . '>' . $label . '</a>';
    }
    echo '</nav></div></header><main class="wrap">';
    if ($f) echo '<div class="flash">' . e($f) . '</div>';
}

function layout_end(): void {
    echo '</main><footer class="wrap foot">StudyTrack &middot; Sistem Pengelolaan Tugas Mahasiswa</footer></body></html>';
}
