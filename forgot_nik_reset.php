<?php
require_once __DIR__ . '/config.php';
header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['ok' => false, 'msg' => 'Method tidak diizinkan']);
    exit;
}

$new_password = (string)($_POST['new_password'] ?? '');
if (strlen($new_password) < 6 || strlen($new_password) > 25) {
    echo json_encode(['ok' => false, 'msg' => 'Password minimal 6 karakter (maks 25).']);
    exit;
}

$fp = $_SESSION['fp_reset'] ?? null;
if (!$fp || empty($fp['user_id']) || empty($fp['expires'])) {
    echo json_encode(['ok' => false, 'msg' => 'Sesi reset tidak valid. Ulangi dari Lupa password.']);
    exit;
}
if (time() > (int)$fp['expires']) {
    unset($_SESSION['fp_reset']);
    echo json_encode(['ok' => false, 'msg' => 'Sesi reset sudah habis. Ulangi dari Lupa password.']);
    exit;
}

$user_id = (int)$fp['user_id'];
$hash = password_hash($new_password, PASSWORD_DEFAULT);

$up = $koneksi->prepare("UPDATE users SET password = ? WHERE id = ? AND role='masyarakat' LIMIT 1");
$up->bind_param('si', $hash, $user_id);
$up->execute();
$up->close();

unset($_SESSION['fp_reset']);

echo json_encode(['ok' => true, 'msg' => 'Password berhasil diubah. Silakan login.']);
exit;
