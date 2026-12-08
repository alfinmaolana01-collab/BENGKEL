<?php
require_once __DIR__ . '/../koneksi.php';
wajib_login();
$halaman = $halaman ?? '';
$judul = $judul ?? 'Bengkel';
$menu = [
    'index'     => ['Dashboard', 'index.php'],
    'pelanggan' => ['Pelanggan', 'pelanggan.php'],
    'kendaraan' => ['Kendaraan', 'kendaraan.php'],
    'servis'    => ['Servis', 'servis.php'],
    'user'      => ['Data User', 'user.php'],
];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($judul) ?> - Bengkel Jaya Motor</title>
    <link href="assets/bootstrap.min.css" rel="stylesheet">
    <link href="assets/datatables.min.css" rel="stylesheet">
    <style>
        body { margin: 0; background: #fff; }
        .topbar { background: #212529; padding: 18px 24px; display: flex; justify-content: space-between; align-items: center; }
        .topbar .brand { font-weight: 700; font-size: 1.4rem; color: #ff8c00; }
        .topbar .user { color: #ff8c00; font-size: .95rem; }
        .layout { display: flex; min-height: calc(100vh - 68px); }
        .sidebar { width: 240px; background: #343a40; flex-shrink: 0; }
        .sidebar a { display: block; padding: 14px 24px; color: #fff; text-decoration: none; }
        .sidebar a:hover { background: #495057; color: #fff; }
        .sidebar a.active { background: #ff8c00; color: #212529; }
        .content { flex: 1; padding: 24px; min-width: 0; background: #f3f4f6; }
        .content h2 { border-left: 6px solid #ff8c00; padding-left: 12px; margin-bottom: 18px; }
        .table { background: #fff; }
        .table thead th { background: #343a40 !important; color: #fff !important; }
        .footer { text-align: center; color: #495057; background: #e9ecef; padding: 14px 0; margin: 32px -24px -24px; }
        .foto-kendaraan { width: 90px; height: 70px; object-fit: cover; border-radius: 4px; }
    </style>
</head>
<body>
<div class="topbar">
    <span class="brand">BENGKEL JAYA MOTOR</span>
    <span class="user">Halo, <?= e($_SESSION['nama'] ?? '') ?></span>
</div>
<div class="layout">
    <nav class="sidebar">
        <?php foreach ($menu as $kunci => $item): ?>
            <a href="<?= $item[1] ?>" class="<?= $halaman === $kunci ? 'active' : '' ?>"><?= $item[0] ?></a>
        <?php endforeach; ?>
        <a href="login/logout.php" onclick="return confirm('Yakin ingin logout?')">Logout</a>
    </nav>
    <main class="content">
<?php if (!empty($_SESSION['flash'])): ?>
<?php $flash = $_SESSION['flash']; unset($_SESSION['flash']); ?>
        <div class="alert alert-<?= e($flash[1]) ?> alert-dismissible fade show" role="alert">
            <?= e($flash[0]) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
<?php endif; ?>