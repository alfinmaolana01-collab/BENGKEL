<?php
require_once 'koneksi.php';
wajib_login();

// Hapus data (POST + token CSRF)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_cek();
    $id = (int)($_POST['hapus'] ?? 0);

    $stmt = $conn->prepare('SELECT foto FROM kendaraan WHERE id = ?');
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $lama = $stmt->get_result()->fetch_assoc();

    try {
        $stmt = $conn->prepare('DELETE FROM kendaraan WHERE id = ?');
        $stmt->bind_param('i', $id);
        $stmt->execute();
        if ($lama && $lama['foto']) {
            @unlink(__DIR__ . '/uploads/' . basename($lama['foto']));
        }
        flash('Data kendaraan berhasil dihapus.');
    } catch (mysqli_sql_exception $ex) {
        flash('Kendaraan tidak bisa dihapus karena masih memiliki riwayat servis.', 'danger');
    }
    header('Location: kendaraan.php');
    exit;
}

$data = $conn->query(
    'SELECT k.*, p.nama AS pelanggan
     FROM kendaraan k JOIN pelanggan p ON p.id = k.pelanggan_id
     ORDER BY k.id DESC'
)->fetch_all(MYSQLI_ASSOC);

$halaman = 'kendaraan';
$judul = 'Data Kendaraan';
include 'partials/header.php';
?>
<h2>Data Kendaraan</h2>
<a href="kendaraan_form.php" class="btn btn-primary mb-3">Tambah Kendaraan</a>

<table class="table table-bordered datatable align-middle">
    <thead>
        <tr>
            <th>No</th><th class="no-sort">Foto</th><th>Plat Nomor</th><th>Merk</th>
            <th>Tipe</th><th>Tahun</th><th>Pemilik</th><th class="no-sort">Aksi</th>
        </tr>
    </thead>
    <tbody>
    <?php foreach ($data as $i => $r): ?>
        <tr>
            <td><?= $i + 1 ?></td>
            <td>
                <?php if ($r['foto']): ?>
                    <img src="uploads/<?= e($r['foto']) ?>" alt="Foto <?= e($r['plat_nomor']) ?>" class="foto-kendaraan">
                <?php else: ?>
                    <span class="text-muted">-</span>
                <?php endif; ?>
            </td>
            <td><?= e($r['plat_nomor']) ?></td>
            <td><?= e($r['merk']) ?></td>
            <td><?= e($r['tipe']) ?></td>
            <td><?= (int)$r['tahun'] ?></td>
            <td><?= e($r['pelanggan']) ?></td>
            <td class="text-nowrap">
                <a href="kendaraan_form.php?id=<?= (int)$r['id'] ?>" class="btn btn-warning btn-sm">Edit</a>
                <form method="post" class="d-inline" onsubmit="return confirm('Hapus kendaraan ini?')">
                    <?= csrf_field() ?>
                    <input type="hidden" name="hapus" value="<?= (int)$r['id'] ?>">
                    <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                </form>
            </td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>
<?php include 'partials/footer.php'; ?>
