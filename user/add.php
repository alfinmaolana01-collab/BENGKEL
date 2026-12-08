<?php
require_once '../koneksi.php';
header('Content-Type: application/json; charset=utf-8');

function balas($sukses, $pesan, $kode = 200) {
    http_response_code($kode);
    echo json_encode(['sukses' => $sukses, 'pesan' => $pesan]);
    exit;
}

if (!isset($_SESSION['user_id'])) {
    balas(false, 'Sesi berakhir, silakan login ulang.', 401);
}
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    balas(false, 'Metode tidak diizinkan.', 405);
}
if (!hash_equals($_SESSION['csrf'] ?? '', $_POST['csrf'] ?? '')) {
    balas(false, 'Token keamanan tidak valid. Muat ulang halaman.', 400);
}

$nama     = trim($_POST['nama'] ?? '');
$username = trim($_POST['username'] ?? '');
$password = $_POST['password'] ?? '';

if ($nama === '') {
    balas(false, 'Nama wajib diisi.', 422);
}
if (!preg_match('/^[A-Za-z0-9_]{3,30}$/', $username)) {
    balas(false, 'Username 3-30 karakter (huruf, angka, underscore).', 422);
}
if (strlen($password) < 6) {
    balas(false, 'Password minimal 6 karakter.', 422);
}

try {
    $hash = password_hash($password, PASSWORD_DEFAULT);
    $stmt = $conn->prepare('INSERT INTO users (nama, username, password) VALUES (?, ?, ?)');
    $stmt->bind_param('sss', $nama, $username, $hash);
    $stmt->execute();
    balas(true, 'User baru berhasil ditambahkan.');
} catch (mysqli_sql_exception $ex) {
    if ($ex->getCode() === 1062) {
        balas(false, 'Username sudah dipakai.', 409);
    }
    balas(false, 'Data gagal disimpan.', 500);
}