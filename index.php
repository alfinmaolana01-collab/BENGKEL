<?php
require_once 'koneksi.php';
wajib_login();

function hitung(mysqli $conn, string $sql): int {
    return (int)$conn->query($sql)->fetch_row()[0];
}

$total_pelanggan = hitung($conn, 'SELECT COUNT(*) FROM pelanggan');
$total_kendaraan = hitung($conn, 'SELECT COUNT(*) FROM kendaraan');
$servis_hari_ini = hitung($conn, 'SELECT COUNT(*) FROM servis WHERE tanggal_servis = CURDATE()');
$belum_selesai   = hitung($conn, "SELECT COUNT(*) FROM servis WHERE status <> 'Selesai'");
$terbaru = array_slice(ambil_servis($conn), 0, 5);

$halaman = 'index';
$judul = 'Dashboard';
include 'partials/header.php';
?>
<h2 class="mb-4">Dashboard</h2>

<div class="row g-3 mb-4">
    <?php
    $kartu = [
        ['Pelanggan', $total_pelanggan],
        ['Kendaraan', $total_kendaraan],
        ['Servis Hari Ini', $servis_hari_ini],
        ['Servis Belum Selesai', $belum_selesai],
    ];
    foreach ($kartu as $k): ?>
        <div class="col-md-3 col-sm-6">
            <div class="card h-100 border-0 shadow-sm" style="background: #fdf3e3; color: #343a40; border-left: 5px solid #e8a65d !important;">
                <div class="card-body">
                    <div class="small text-muted"><?= e($k[0]) ?></div>
                    <div class="fw-bold" style="font-size: 2.2rem; line-height: 1.2;"><?= $k[1] ?></div>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
</div>

<h5>Servis Terbaru</h5>
<table class="table table-bordered table-sm">
    <thead>
        <tr><th>Tanggal</th><th>Pelanggan</th><th>Kendaraan</th><th>Keluhan</th><th>Status</th></tr>
    </thead>
    <tbody>
    <?php if (!$terbaru): ?>
        <tr><td colspan="5" class="text-center text-muted">Belum ada data servis.</td></tr>
    <?php endif; ?>
    <?php foreach ($terbaru as $s): ?>
        <tr>
            <td><?= date('d/m/Y', strtotime($s['tanggal_servis'])) ?></td>
            <td><?= e($s['pelanggan']) ?></td>
            <td><?= e($s['plat_nomor']) ?> - <?= e($s['merk'] . ' ' . $s['tipe']) ?></td>
            <td><?= e($s['keluhan']) ?></td>
            <td><span class="badge <?= badge_status($s['status']) ?>"><?= e($s['status']) ?></span></td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>
<?php include 'partials/footer.php'; ?>