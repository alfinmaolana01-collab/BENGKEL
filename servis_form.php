<?php
require_once 'koneksi.php';
wajib_login();

$id = (int)($_GET['id'] ?? 0);
$row = ['kendaraan_id' => '', 'tanggal_servis' => date('Y-m-d'), 'keluhan' => '', 'biaya' => 0, 'status' => 'Menunggu'];

if ($id) {
    $stmt = $conn->prepare('SELECT kendaraan_id, tanggal_servis, keluhan, biaya, status FROM servis WHERE id = ?');
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $row = $stmt->get_result()->fetch_assoc();
    if (!$row) {
        flash('Data servis tidak ditemukan.', 'danger');
        header('Location: servis.php');
        exit;
    }
}

$kendaraan = $conn->query(
    'SELECT k.id, k.plat_nomor, k.merk, k.tipe, p.nama AS pelanggan
     FROM kendaraan k JOIN pelanggan p ON p.id = k.pelanggan_id
     ORDER BY k.plat_nomor'
)->fetch_all(MYSQLI_ASSOC);
$idKendaraanValid = array_map('intval', array_column($kendaraan, 'id'));

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_cek();
    $row = [
        'kendaraan_id'   => (int)($_POST['kendaraan_id'] ?? 0),
        'tanggal_servis' => trim($_POST['tanggal_servis'] ?? ''),
        'keluhan'        => trim($_POST['keluhan'] ?? ''),
        'biaya'          => $_POST['biaya'] ?? '',
        'status'         => $_POST['status'] ?? '',
    ];
    $biaya = filter_var($row['biaya'], FILTER_VALIDATE_INT);
    $tgl = DateTime::createFromFormat('Y-m-d', $row['tanggal_servis']);

    if (!in_array($row['kendaraan_id'], $idKendaraanValid, true)) {
        $error = 'Pilih kendaraan.';
    } elseif (!$tgl || $tgl->format('Y-m-d') !== $row['tanggal_servis']) {
        $error = 'Tanggal servis tidak valid.';
    } elseif ($row['keluhan'] === '') {
        $error = 'Keluhan wajib diisi.';
    } elseif ($biaya === false || $biaya < 0) {
        $error = 'Biaya harus berupa angka 0 atau lebih.';
    } elseif (!in_array($row['status'], STATUS_SERVIS, true)) {
        $error = 'Status tidak valid.';
    } else {
        if ($id) {
            $stmt = $conn->prepare('UPDATE servis SET kendaraan_id = ?, tanggal_servis = ?, keluhan = ?, biaya = ?, status = ? WHERE id = ?');
            $stmt->bind_param('issisi', $row['kendaraan_id'], $row['tanggal_servis'], $row['keluhan'], $biaya, $row['status'], $id);
        } else {
            $stmt = $conn->prepare('INSERT INTO servis (kendaraan_id, tanggal_servis, keluhan, biaya, status) VALUES (?, ?, ?, ?, ?)');
            $stmt->bind_param('issis', $row['kendaraan_id'], $row['tanggal_servis'], $row['keluhan'], $biaya, $row['status']);
        }
        $stmt->execute();
        flash($id ? 'Data servis berhasil diubah.' : 'Data servis berhasil ditambahkan.');
        header('Location: servis.php');
        exit;
    }
}

$halaman = 'servis';
$judul = $id ? 'Ubah Servis' : 'Tambah Servis';
include 'partials/header.php';
?>
<h2><?= e($judul) ?></h2>
<?php if ($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>

<form method="post" style="max-width: 560px">
    <?= csrf_field() ?>
    <div class="mb-3">
        <label class="form-label" for="kendaraan_id">Kendaraan</label>
        <select class="form-select" id="kendaraan_id" name="kendaraan_id" required>
            <option value="">-- Pilih kendaraan --</option>
            <?php foreach ($kendaraan as $k): ?>
                <option value="<?= (int)$k['id'] ?>" <?= (int)$row['kendaraan_id'] === (int)$k['id'] ? 'selected' : '' ?>>
                    <?= e($k['plat_nomor'] . ' - ' . $k['merk'] . ' ' . $k['tipe'] . ' (' . $k['pelanggan'] . ')') ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="mb-3">
        <label class="form-label" for="tanggal_servis">Tanggal Servis</label>
        <input type="date" class="form-control" id="tanggal_servis" name="tanggal_servis" value="<?= e($row['tanggal_servis']) ?>" required>
    </div>
    <div class="mb-3">
        <label class="form-label" for="keluhan">Keluhan / Pekerjaan</label>
        <textarea class="form-control" id="keluhan" name="keluhan" rows="3" required><?= e($row['keluhan']) ?></textarea>
    </div>
    <div class="mb-3">
        <label class="form-label" for="biaya">Biaya (Rp)</label>
        <input type="number" class="form-control" id="biaya" name="biaya" value="<?= e($row['biaya']) ?>" min="0" step="1000" required>
    </div>
    <div class="mb-3">
        <label class="form-label" for="status">Status</label>
        <select class="form-select" id="status" name="status" required>
            <?php foreach (STATUS_SERVIS as $s): ?>
                <option value="<?= $s ?>" <?= $row['status'] === $s ? 'selected' : '' ?>><?= $s ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    <button type="submit" class="btn btn-primary">Simpan</button>
    <a href="servis.php" class="btn btn-secondary">Batal</a>
</form>
<?php include 'partials/footer.php'; ?>
