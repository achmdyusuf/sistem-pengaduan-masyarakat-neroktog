<?php
require_once __DIR__ . '/config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

$username = trim($_POST['username'] ?? '');
$password = trim($_POST['password'] ?? '');

// Validasi kosong
if ($username === '' || $password === '') {
    $_SESSION['flash_error'] = 'Username dan password wajib diisi.';
    header('Location: index.php');
    exit;
}

// Validasi panjang (server-side agar tidak bisa disiasati)
// Samakan dengan UI: username maks 15, password izinkan hingga 128
if (mb_strlen($username) > 15) {
    $_SESSION['flash_error'] = 'Username maksimal 15 karakter.';
    header('Location: index.php');
    exit;
}
if (mb_strlen($password) > 128) {
    $_SESSION['flash_error'] = 'Password terlalu panjang.';
    header('Location: index.php');
    exit;
}

$sql  = "SELECT id, username, password, nama_lengkap, role FROM users WHERE username = ?";
$stmt = $koneksi->prepare($sql);
$stmt->bind_param('s', $username);
$stmt->execute();
$res  = $stmt->get_result();
$user = $res->fetch_assoc();

if (!$user || !password_verify($password, $user['password'])) {
    $_SESSION['flash_error'] = 'Username atau password salah.';
    header('Location: index.php');
    exit;
}

$_SESSION['user'] = [
    'id'           => $user['id'],
    'username'     => $user['username'],
    'nama_lengkap' => $user['nama_lengkap'],
    'role'         => $user['role']
];

// Tampilkan sapaan sekali ketika masuk dashboard
$_SESSION['flash_welcome'] = true;

// Redirect sesuai role
switch ($user['role']) {
    case 'admin':
        header('Location: dashboard/admin/');
        break;

    case 'petugas':
        header('Location: dashboard/petugas/');
        break;

    case 'lurah':
        header('Location: dashboard/lurah/');
        break;

    case 'masyarakat':
    default:
        header('Location: dashboard/masyarakat/');
        break;
}
exit;
