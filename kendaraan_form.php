<?php
require_once 'koneksi.php';
wajib_login();

$id = (int)($_GET['id'] ?? 0);
$row = ['pelanggan_id' => '', 'plat_nomor' => '', 'merk' => '', 'tipe' => '', 'tahun' => date('Y'), 'foto' => null];

if ($id) {
    $stmt = $conn->prepare('SELECT pelanggan_id, plat_nomor, merk, tipe, tahun, foto FROM kendaraan WHERE id = ?');
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $row = $stmt->get_result()->fetch_assoc();
    if (!$row) {
        flash('Data kendaraan tidak ditemukan.', 'danger');
        header('Location: kendaraan.php');
        exit;
    }
}
$fotoLama = $row['foto'];

$pelanggan = $conn->query('SELECT id, nama FROM pelanggan ORDER BY nama')->fetch_all(MYSQLI_ASSOC);
$idPelangganValid = array_map('intval', array_column($pelanggan, 'id'));

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_cek();
    $plat  = strtoupper(preg_replace('/\s+/', ' ', trim($_POST['plat_nomor'] ?? '')));
    $tahun = filter_var($_POST['tahun'] ?? '', FILTER_VALIDATE_INT);
    $row = [
        'pelanggan_id' => (int)($_POST['pelanggan_id'] ?? 0),
        'plat_nomor'   => $plat,
        'merk'         => trim($_POST['merk'] ?? ''),
        'tipe'         => trim($_POST['tipe'] ?? ''),
        'tahun'        => $_POST['tahun'] ?? '',
        'foto'         => $fotoLama,
    ];

    // Validasi input
    if (!in_array($row['pelanggan_id'], $idPelangganValid, true)) {
        $error = 'Pilih pemilik kendaraan.';
    } elseif (!preg_match('/^[A-Z]{1,2} ?[0-9]{1,4} ?[A-Z]{0,3}$/', $plat)) {
        $error = 'Format plat nomor tidak valid (contoh: B 1234 XYZ).';
    } elseif ($row['merk'] === '' || $row['tipe'] === '') {
        $error = 'Merk dan tipe wajib diisi.';
    } elseif ($tahun === false || $tahun < 1980 || $tahun > (int)date('Y') + 1) {
        $error = 'Tahun kendaraan tidak valid.';
    }

    // Validasi upload foto (opsional)
    $fotoBaru = null;
    if ($error === '' && !empty($_FILES['foto']['name'])) {
        $f = $_FILES['foto'];
        $tipeGambar = [IMAGETYPE_JPEG => 'jpg', IMAGETYPE_PNG => 'png', IMAGETYPE_WEBP => 'webp'];
        if ($f['error'] !== UPLOAD_ERR_OK) {
            $error = 'Upload foto gagal.';
        } elseif ($f['size'] > 2 * 1024 * 1024) {
            $error = 'Ukuran foto maksimal 2 MB.';
        } else {
            $info = @getimagesize($f['tmp_name']);
            if (!$info || !isset($tipeGambar[$info[2]])) {
                $error = 'Foto harus berformat JPG, PNG, atau WEBP.';
            } else {
                $fotoBaru = bin2hex(random_bytes(8)) . '.' . $tipeGambar[$info[2]];
                if (!move_uploaded_file($f['tmp_name'], __DIR__ . '/uploads/' . $fotoBaru)) {
                    $error = 'Foto gagal disimpan. Pastikan folder uploads dapat ditulis.';
                    $fotoBaru = null;
                }
            }
        }
    }

    if ($error === '') {
        $fotoSimpan = $fotoBaru ?? $fotoLama;
        try {
            if ($id) {
                $stmt = $conn->prepare('UPDATE kendaraan SET pelanggan_id = ?, plat_nomor = ?, merk = ?, tipe = ?, tahun = ?, foto = ? WHERE id = ?');
                $stmt->bind_param('isssisi', $row['pelanggan_id'], $plat, $row['merk'], $row['tipe'], $tahun, $fotoSimpan, $id);
            } else {
                $stmt = $conn->prepare('INSERT INTO kendaraan (pelanggan_id, plat_nomor, merk, tipe, tahun, foto) VALUES (?, ?, ?, ?, ?, ?)');
                $stmt->bind_param('isssis', $row['pelanggan_id'], $plat, $row['merk'], $row['tipe'], $tahun, $fotoSimpan);
            }
            $stmt->execute();
            if ($fotoBaru && $fotoLama) {
                @unlink(__DIR__ . '/uploads/' . basename($fotoLama));
            }
            flash($id ? 'Data kendaraan berhasil diubah.' : 'Kendaraan baru berhasil ditambahkan.');
            header('Location: kendaraan.php');
            exit;
        } catch (mysqli_sql_exception $ex) {
            if ($fotoBaru) {
                @unlink(__DIR__ . '/uploads/' . $fotoBaru);
            }
            $error = ($ex->getCode() === 1062) ? 'Plat nomor sudah terdaftar.' : 'Data gagal disimpan.';
        }
    }
}

$halaman = 'kendaraan';
$judul = $id ? 'Ubah Kendaraan' : 'Tambah Kendaraan';
include 'partials/header.php';
?>
<h2><?= e($judul) ?></h2>
<?php if ($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>

<form method="post" enctype="multipart/form-data" style="max-width: 560px">
    <?= csrf_field() ?>
    <div class="mb-3">
        <label class="form-label" for="pelanggan_id">Pemilik (Pelanggan)</label>
        <select class="form-select" id="pelanggan_id" name="pelanggan_id" required>
            <option value="">-- Pilih pelanggan --</option>
            <?php foreach ($pelanggan as $p): ?>
                <option value="<?= (int)$p['id'] ?>" <?= (int)$row['pelanggan_id'] === (int)$p['id'] ? 'selected' : '' ?>><?= e($p['nama']) ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="mb-3">
        <label class="form-label" for="plat_nomor">Plat Nomor</label>
        <input type="text" class="form-control" id="plat_nomor" name="plat_nomor" value="<?= e($row['plat_nomor']) ?>" placeholder="B 1234 XYZ" required>
    </div>
    <div class="row">
        <div class="col-md-6 mb-3">
            <label class="form-label" for="merk">Merk</label>
            <input type="text" class="form-control" id="merk" name="merk" value="<?= e($row['merk']) ?>" required>
        </div>
        <div class="col-md-6 mb-3">
            <label class="form-label" for="tipe">Tipe</label>
            <input type="text" class="form-control" id="tipe" name="tipe" value="<?= e($row['tipe']) ?>" required>
        </div>
    </div>
    <div class="mb-3">
        <label class="form-label" for="tahun">Tahun</label>
        <input type="number" class="form-control" id="tahun" name="tahun" value="<?= e($row['tahun']) ?>" min="1980" max="<?= (int)date('Y') + 1 ?>" required>
    </div>
    <div class="mb-3">
        <label class="form-label" for="foto">Foto Kendaraan (opsional, JPG/PNG/WEBP, maks. 2 MB)</label>
        <?php if ($fotoLama): ?>
            <div class="mb-2"><img src="uploads/<?= e($fotoLama) ?>" alt="Foto saat ini" class="foto-kendaraan"></div>
        <?php endif; ?>
        <input type="file" class="form-control" id="foto" name="foto" accept="image/jpeg,image/png,image/webp">
        <?php if ($id): ?><div class="form-text">Kosongkan jika tidak ingin mengganti foto.</div><?php endif; ?>
    </div>
    <button type="submit" class="btn btn-primary">Simpan</button>
    <a href="kendaraan.php" class="btn btn-secondary">Batal</a>
</form>
<?php include 'partials/footer.php'; ?>
