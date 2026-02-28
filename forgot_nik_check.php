<?php
require_once __DIR__ . '/config.php';
header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['ok' => false, 'msg' => 'Method tidak diizinkan']);
    exit;
}

$nik = preg_replace('/\D+/', '', $_POST['nik'] ?? '');
$nik = substr($nik, 0, 16);

if (strlen($nik) !== 16) {
    echo json_encode(['ok' => false, 'msg' => 'NIK wajib 16 digit angka.']);
    exit;
}

$stmt = $koneksi->prepare("SELECT id FROM users WHERE nik = ? AND role='masyarakat' LIMIT 1");
$stmt->bind_param('s', $nik);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$user) {
    echo json_encode(['ok' => false, 'msg' => 'NIK tidak terdaftar.']);
    exit;
}

// izin reset (5 menit)
$_SESSION['fp_reset'] = [
    'user_id' => (int)$user['id'],
    'expires' => time() + 300
];

echo json_encode(['ok' => true, 'msg' => 'NIK valid. Silakan buat password baru.']);
exit;
