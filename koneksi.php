<?php
// Konfigurasi koneksi database + fungsi bantu
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
try {
    $conn = new mysqli('localhost', 'root', '', 'bengkel');
    $conn->set_charset('utf8mb4');
} catch (mysqli_sql_exception $ex) {
    die('Koneksi database gagal. Pastikan MySQL menyala dan database "bengkel" sudah di-import.');
}

const STATUS_SERVIS = ['Menunggu', 'Dikerjakan', 'Selesai'];

// Escape output supaya aman dari XSS
function e($s) {
    return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8');
}

function rupiah($n) {
    return 'Rp ' . number_format((int)$n, 0, ',', '.');
}

// Halaman wajib login
function wajib_login() {
    if (!isset($_SESSION['user_id'])) {
        header('Location: login.php');
        exit;
    }
}

// Pesan sekali tampil (setelah simpan / hapus)
function flash($pesan, $tipe = 'success') {
    $_SESSION['flash'] = [$pesan, $tipe];
}

// Perlindungan CSRF untuk semua form POST
function csrf_token() {
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(16));
    }
    return $_SESSION['csrf'];
}
function csrf_field() {
    return '<input type="hidden" name="csrf" value="' . csrf_token() . '">';
}
function csrf_cek() {
    if (!hash_equals($_SESSION['csrf'] ?? '', $_POST['csrf'] ?? '')) {
        http_response_code(400);
        die('Token keamanan tidak valid. Silakan kembali dan coba lagi.');
    }
}

function badge_status($s) {
    $map = ['Menunggu' => 'bg-secondary', 'Dikerjakan' => 'bg-warning text-dark', 'Selesai' => 'bg-success'];
    return $map[$s] ?? 'bg-light text-dark';
}

// Ambil data servis (gabungan 3 tabel) dengan filter opsional. Dipakai halaman servis & laporan PDF.
function ambil_servis(mysqli $conn, string $bulan = '', string $status = ''): array {
    $sql = 'SELECT s.id, s.kendaraan_id, s.tanggal_servis, s.keluhan, s.biaya,
               s.status AS status,
               k.plat_nomor, k.merk, k.tipe, p.nama AS pelanggan
        FROM servis s
        JOIN kendaraan k ON k.id = s.kendaraan_id
        JOIN pelanggan p ON p.id = k.pelanggan_id';$where = [];
    $types = '';
    $params = [];
    if (preg_match('/^\d{4}-\d{2}$/', $bulan)) {
        $where[] = "DATE_FORMAT(s.tanggal_servis, '%Y-%m') = ?";
        $types .= 's';
        $params[] = $bulan;
    }
    if (in_array($status, STATUS_SERVIS, true)) {
        $where[] = 's.status = ?';
        $types .= 's';
        $params[] = $status;
    }
    if ($where) {
        $sql .= ' WHERE ' . implode(' AND ', $where);
    }
    $sql .= ' ORDER BY s.tanggal_servis DESC, s.id DESC';
    $stmt = $conn->prepare($sql);
    if ($params) {
        $stmt->bind_param($types, ...$params);
    }
    $stmt->execute();
    return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
}
