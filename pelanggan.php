<?php
require_once 'koneksi.php';
wajib_login();

// Hapus data (POST + token CSRF)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_cek();
    $id = (int)($_POST['hapus'] ?? 0);
    try {
        $stmt = $conn->prepare('DELETE FROM pelanggan WHERE id = ?');
        $stmt->bind_param('i', $id);
        $stmt->execute();
        flash('Data pelanggan berhasil dihapus.');
    } catch (mysqli_sql_exception $ex) {
        flash('Pelanggan tidak bisa dihapus karena masih memiliki data kendaraan.', 'danger');
    }
    header('Location: pelanggan.php');
    exit;
}

$data = $conn->query('SELECT * FROM pelanggan ORDER BY id DESC')->fetch_all(MYSQLI_ASSOC);

$halaman = 'pelanggan';
$judul = 'Data Pelanggan';
include 'partials/header.php';
?>
<h2>Data Pelanggan</h2>
<a href="pelanggan_form.php" class="btn btn-primary mb-3">Tambah Pelanggan</a>

<table class="table table-bordered datatable">
    <thead>
        <tr><th>No</th><th>Nama</th><th>No. HP</th><th>Alamat</th><th class="no-sort">Aksi</th></tr>
    </thead>
    <tbody>
    <?php foreach ($data as $i => $r): ?>
        <tr>
            <td><?= $i + 1 ?></td>
            <td><?= e($r['nama']) ?></td>
            <td><?= e($r['no_hp']) ?></td>
            <td><?= e($r['alamat']) ?></td>
            <td class="text-nowrap">
                <a href="pelanggan_form.php?id=<?= (int)$r['id'] ?>" class="btn btn-warning btn-sm">Edit</a>
                <form method="post" class="d-inline" onsubmit="return confirm('Hapus pelanggan ini?')">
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
