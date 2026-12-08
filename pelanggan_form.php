<?php
require_once 'koneksi.php';
wajib_login();

$id = (int)($_GET['id'] ?? 0);
$row = ['nama' => '', 'no_hp' => '', 'alamat' => ''];

if ($id) {
    $stmt = $conn->prepare('SELECT nama, no_hp, alamat FROM pelanggan WHERE id = ?');
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $row = $stmt->get_result()->fetch_assoc();
    if (!$row) {
        flash('Data pelanggan tidak ditemukan.', 'danger');
        header('Location: pelanggan.php');
        exit;
    }
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_cek();
    $row = [
        'nama'   => trim($_POST['nama'] ?? ''),
        'no_hp'  => trim($_POST['no_hp'] ?? ''),
        'alamat' => trim($_POST['alamat'] ?? ''),
    ];

    if ($row['nama'] === '' || $row['alamat'] === '') {
        $error = 'Nama dan alamat wajib diisi.';
    } elseif (!preg_match('/^[0-9+\-\s]{8,20}$/', $row['no_hp'])) {
        $error = 'No. HP tidak valid (8-20 digit angka).';
    } else {
        if ($id) {
            $stmt = $conn->prepare('UPDATE pelanggan SET nama = ?, no_hp = ?, alamat = ? WHERE id = ?');
            $stmt->bind_param('sssi', $row['nama'], $row['no_hp'], $row['alamat'], $id);
        } else {
            $stmt = $conn->prepare('INSERT INTO pelanggan (nama, no_hp, alamat) VALUES (?, ?, ?)');
            $stmt->bind_param('sss', $row['nama'], $row['no_hp'], $row['alamat']);
        }
        $stmt->execute();
        flash($id ? 'Data pelanggan berhasil diubah.' : 'Pelanggan baru berhasil ditambahkan.');
        header('Location: pelanggan.php');
        exit;
    }
}

$halaman = 'pelanggan';
$judul = $id ? 'Ubah Pelanggan' : 'Tambah Pelanggan';
include 'partials/header.php';
?>
<h2><?= e($judul) ?></h2>
<?php if ($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>

<form method="post" style="max-width: 560px">
    <?= csrf_field() ?>
    <div class="mb-3">
        <label class="form-label" for="nama">Nama</label>
        <input type="text" class="form-control" id="nama" name="nama" value="<?= e($row['nama']) ?>" required>
    </div>
    <div class="mb-3">
        <label class="form-label" for="no_hp">No. HP</label>
        <input type="text" class="form-control" id="no_hp" name="no_hp" value="<?= e($row['no_hp']) ?>" required>
    </div>
    <div class="mb-3">
        <label class="form-label" for="alamat">Alamat</label>
        <textarea class="form-control" id="alamat" name="alamat" rows="3" required><?= e($row['alamat']) ?></textarea>
    </div>
    <button type="submit" class="btn btn-primary">Simpan</button>
    <a href="pelanggan.php" class="btn btn-secondary">Batal</a>
</form>
<?php include 'partials/footer.php'; ?>
