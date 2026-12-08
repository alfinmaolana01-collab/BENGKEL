<?php
require_once 'koneksi.php';
wajib_login();

// Hapus data (POST + token CSRF)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_cek();
    $id = (int)($_POST['hapus'] ?? 0);
    $stmt = $conn->prepare('DELETE FROM servis WHERE id = ?');
    $stmt->bind_param('i', $id);
    $stmt->execute();
    flash('Data servis berhasil dihapus.');
    header('Location: servis.php');
    exit;
}

$bulan  = $_GET['bulan'] ?? '';
$status = $_GET['status'] ?? '';
$data = ambil_servis($conn, $bulan, $status);
$total = array_sum(array_column($data, 'biaya'));

$halaman = 'servis';
$judul = 'Data Servis';
include 'partials/header.php';
?>
<h2>Data Servis</h2>
<a href="servis_form.php" class="btn btn-primary mb-3">Tambah Servis</a>

<form method="get" class="row g-2 align-items-end mb-3">
    <div class="col-auto">
        <label class="form-label mb-0" for="bulan">Bulan</label>
        <input type="month" class="form-control" id="bulan" name="bulan" value="<?= e($bulan) ?>">
    </div>
    <div class="col-auto">
        <label class="form-label mb-0" for="status">Status</label>
        <select class="form-select" id="status" name="status">
            <option value="">Semua</option>
            <?php foreach (STATUS_SERVIS as $s): ?>
                <option value="<?= $s ?>" <?= $status === $s ? 'selected' : '' ?>><?= $s ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="col-auto">
        <button type="submit" class="btn btn-outline-primary">Tampilkan</button>
        <a href="servis.php" class="btn btn-outline-secondary">Reset</a>
        <button type="submit" formaction="cetak_pdf.php" formtarget="_blank" class="btn btn-danger">Cetak PDF</button>
    </div>
</form>

<table class="table table-bordered datatable">
    <thead>
        <tr>
            <th>No</th><th>Tanggal</th><th>Pelanggan</th><th>Kendaraan</th>
            <th>Keluhan</th><th>Biaya</th><th>Status</th><th class="no-sort">Aksi</th>
        </tr>
    </thead>
    <tbody>
    <?php foreach ($data as $i => $r): ?>
        <tr>
            <td><?= $i + 1 ?></td>
            <td data-order="<?= e($r['tanggal_servis']) ?>"><?= date('d/m/Y', strtotime($r['tanggal_servis'])) ?></td>
            <td><?= e($r['pelanggan']) ?></td>
            <td><?= e($r['plat_nomor']) ?><br><small class="text-muted"><?= e($r['merk'] . ' ' . $r['tipe']) ?></small></td>
            <td><?= e($r['keluhan']) ?></td>
            <td data-order="<?= (int)$r['biaya'] ?>"><?= rupiah($r['biaya']) ?></td>
            <td><span class="badge <?= badge_status($r['status']) ?>"><?= e($r['status']) ?></span></td>
            <td class="text-nowrap">
                <a href="servis_form.php?id=<?= (int)$r['id'] ?>" class="btn btn-warning btn-sm">Edit</a>
                <form method="post" class="d-inline" onsubmit="return confirm('Hapus data servis ini?')">
                    <?= csrf_field() ?>
                    <input type="hidden" name="hapus" value="<?= (int)$r['id'] ?>">
                    <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                </form>
            </td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>
<p class="fw-bold">Total biaya (sesuai filter): <?= rupiah($total) ?></p>
<?php include 'partials/footer.php'; ?>
