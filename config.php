<?php
// SESUAIKAN nama DB di sini. Pakai 'skripsi-neroktog' atau 'skripsi_neroktog' sesuai yang kamu buat.
$DB_HOST = 'localhost';
$DB_USER = 'root';
$DB_PASS = '';
$DB_NAME = 'skripsi-neroktog';

$koneksi = @new mysqli($DB_HOST, $DB_USER, $DB_PASS, $DB_NAME);
if ($koneksi->connect_errno) {
    die('Koneksi database gagal: ' . $koneksi->connect_error);
}

date_default_timezone_set('Asia/Jakarta');
session_start();

/**
 * Format tanggal angka: "dd-mm-yyyy" dan opsional jam:menit.
 *
 * @param mixed $datetime String datetime, timestamp, atau DateTime
 * @param bool $with_time true untuk menambahkan jam:menit (default: true)
 */
function format_tanggal_id($datetime, bool $with_time = true): string
{
    if (empty($datetime)) {
        return '-';
    }

    if ($datetime instanceof DateTimeInterface) {
        $ts = $datetime->getTimestamp();
    } else {
        $ts = is_numeric($datetime) ? (int)$datetime : strtotime((string)$datetime);
    }

    if (!$ts) {
        return '-';
    }

    $hasil = date('d-m-Y', $ts);

    if ($with_time) {
        $hasil .= ' ' . date('H:i', $ts);
    }

    return $hasil;
}

/**
 * Ambil jumlah pengaduan per status.
 *
 * @param mysqli $db
 * @param int|null $user_id Jika diisi, hanya hitung milik user ini. Null = semua.
 * @return array status => jumlah
 */
function get_status_counts(mysqli $db, ?int $user_id = null): array
{
    $default = [
        'belum_diproses' => 0,
        'proses'         => 0,
        'pengerjaan'     => 0,
        'selesai'        => 0,
        'ditolak'        => 0,
    ];

    $exists = $db->query("SHOW TABLES LIKE 'pengaduan'");
    if (!$exists || $exists->num_rows === 0) return $default;

    $sql = "
        SELECT
            SUM(status = 'belum_diproses') AS belum_diproses,
            SUM(status = 'proses')         AS proses,
            SUM(status = 'pengerjaan')     AS pengerjaan,
            SUM(status = 'selesai')        AS selesai,
            SUM(status = 'ditolak')        AS ditolak
        FROM pengaduan
    ";

    if ($user_id !== null) {
        $sql .= " WHERE user_id = ?";
        $stmt = $db->prepare($sql);
        if (!$stmt) return $default;
        $stmt->bind_param('i', $user_id);
        $stmt->execute();
        $row = $stmt->get_result()->fetch_assoc();
        return $row ? array_map('intval', $row) : $default;
    }

    $res = $db->query($sql);
    if (!$res) return $default;
    $row = $res->fetch_assoc();
    return $row ? array_map('intval', $row) : $default;
}
