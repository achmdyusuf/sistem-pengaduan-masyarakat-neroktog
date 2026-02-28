<?php
// register_masyarakat.php
require_once __DIR__ . '/config.php';
header('Content-Type: application/json; charset=utf-8');

// ambil data dari form
$nama   = trim($_POST['nama_lengkap'] ?? '');
$nik    = preg_replace('/\D+/', '', $_POST['nik'] ?? ''); // hanya angka
$user   = trim($_POST['username'] ?? '');
$email  = trim($_POST['email'] ?? '');
$telp   = preg_replace('/\D+/', '', $_POST['telp'] ?? '');
$pass   = $_POST['password'] ?? '';
$alamat = trim($_POST['alamat'] ?? '');

// ================== VALIDASI SERVER-SIDE ==================

// nama
if (!(strlen($nama) >= 3 && strlen($nama) <= 25)) {
    echo json_encode(['ok' => false, 'msg' => 'Nama lengkap 3-25 karakter.']);
    exit;
}

// NIK: wajib 16 digit angka
if (strlen($nik) !== 16) {
    echo json_encode(['ok' => false, 'msg' => 'NIK harus 16 digit angka.']);
    exit;
}

// username
if (!(strlen($user) >= 3 && strlen($user) <= 15)) {
    echo json_encode(['ok' => false, 'msg' => 'Username 3-15 karakter.']);
    exit;
}
if (!preg_match('/^[a-z0-9]+$/', $user)) {
    echo json_encode(['ok' => false, 'msg' => 'Username hanya boleh huruf kecil tanpa spasi.']);
    exit;
}

// email
if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 100) {
    echo json_encode(['ok' => false, 'msg' => 'Email tidak valid (maks 100 karakter).']);
    exit;
}

// telp
if (!($telp !== '' && strlen($telp) <= 15)) {
    echo json_encode(['ok' => false, 'msg' => 'No. telp wajib diisi (maks 15 digit).']);
    exit;
}

// password
if (!(strlen($pass) >= 6 && strlen($pass) <= 25)) {
    echo json_encode(['ok' => false, 'msg' => 'Password 6-25 karakter.']);
    exit;
}

// alamat
if (!(strlen($alamat) > 0 && strlen($alamat) <= 250)) {
    echo json_encode(['ok' => false, 'msg' => 'Alamat wajib diisi (maks 250).']);
    exit;
}

// ================== CEK DUPLIKAT (NIK / USERNAME SAJA) ==================
$stmt = $koneksi->prepare("
    SELECT nik, username
    FROM users
    WHERE nik = ? OR username = ?
    LIMIT 1
");
$stmt->bind_param('ss', $nik, $user);
$stmt->execute();
$dup = $stmt->get_result()->fetch_assoc();
$stmt->close();

if ($dup) {
    $msg = 'Data sudah digunakan.';
    if ($dup['nik'] === $nik) {
        $msg = 'Nome Induk Kependudukan (NIK) Sudah Digunakan';
    } elseif ($dup['username'] === $user) {
        $msg = 'Username Sudah Digunakan';
    }
    echo json_encode([
        'ok'  => false,
        'msg' => $msg
    ]);
    exit;
}

// ================== SIMPAN DATA ==================

// Hash password
$hash = password_hash($pass, PASSWORD_DEFAULT);

// Insert ke tabel users
$stmt = $koneksi->prepare("
  INSERT INTO users (username, email, password, nama_lengkap, nik, role, alamat, telp, created_at)
  VALUES (?, ?, ?, ?, ?, 'masyarakat', ?, ?, NOW())
");
$stmt->bind_param('sssssss', $user, $email, $hash, $nama, $nik, $alamat, $telp);
$ok = $stmt->execute();
$stmt->close();

if ($ok) {
    echo json_encode(['ok' => true, 'msg' => 'Kamu berhasil mendaftar.']);
} else {
    echo json_encode(['ok' => false, 'msg' => 'Pendaftaran gagal di server.']);
}

