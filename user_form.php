<?php
require_once 'koneksi.php';
wajib_login();

$id = (int)($_GET['id'] ?? 0);
$row = ['nama' => '', 'username' => ''];

if ($id) {
    $stmt = $conn->prepare('SELECT nama, username FROM users WHERE id = ?');
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $row = $stmt->get_result()->fetch_assoc();
    if (!$row) {
        flash('User tidak ditemukan.', 'danger');
        header('Location: user.php');
        exit;
    }
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_cek();
    $row = [
        'nama'     => trim($_POST['nama'] ?? ''),
        'username' => trim($_POST['username'] ?? ''),
    ];
    $password = $_POST['password'] ?? '';

    if ($row['nama'] === '') {
        $error = 'Nama wajib diisi.';
    } elseif (!preg_match('/^[A-Za-z0-9_]{3,30}$/', $row['username'])) {
        $error = 'Username 3-30 karakter (huruf, angka, underscore).';
    } elseif (($id === 0 || $password !== '') && strlen($password) < 6) {
        $error = 'Password minimal 6 karakter.';
    } else {
        try {
            if ($id && $password === '') {
                $stmt = $conn->prepare('UPDATE users SET nama = ?, username = ? WHERE id = ?');
                $stmt->bind_param('ssi', $row['nama'], $row['username'], $id);
            } elseif ($id) {
                $hash = password_hash($password, PASSWORD_DEFAULT);
                $stmt = $conn->prepare('UPDATE users SET nama = ?, username = ?, password = ? WHERE id = ?');
                $stmt->bind_param('sssi', $row['nama'], $row['username'], $hash, $id);
            } else {
                $hash = password_hash($password, PASSWORD_DEFAULT);
                $stmt = $conn->prepare('INSERT INTO users (nama, username, password) VALUES (?, ?, ?)');
                $stmt->bind_param('sss', $row['nama'], $row['username'], $hash);
            }
            $stmt->execute();
            if ($id === (int)$_SESSION['user_id']) {
                $_SESSION['nama'] = $row['nama'];
            }
            flash($id ? 'Data user berhasil diubah.' : 'User baru berhasil ditambahkan.');
            header('Location: user.php');
            exit;
        } catch (mysqli_sql_exception $ex) {
            $error = ($ex->getCode() === 1062) ? 'Username sudah dipakai.' : 'Data gagal disimpan.';
        }
    }
}

$halaman = 'user';
$judul = $id ? 'Ubah User' : 'Tambah User';
include 'partials/header.php';
?>
<h2><?= e($judul) ?></h2>
<?php if ($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>

<form method="post" style="max-width: 560px" autocomplete="off">
    <?= csrf_field() ?>
    <div class="mb-3">
        <label class="form-label" for="nama">Nama</label>
        <input type="text" class="form-control" id="nama" name="nama" value="<?= e($row['nama']) ?>" required>
    </div>
    <div class="mb-3">
        <label class="form-label" for="username">Username</label>
        <input type="text" class="form-control" id="username" name="username" value="<?= e($row['username']) ?>" required>
    </div>
    <div class="mb-3">
        <label class="form-label" for="password">Password</label>
        <input type="password" class="form-control" id="password" name="password" <?= $id ? '' : 'required' ?>>
        <?php if ($id): ?><div class="form-text">Kosongkan jika tidak ingin mengganti password.</div><?php endif; ?>
    </div>
    <button type="submit" class="btn btn-primary">Simpan</button>
    <a href="user.php" class="btn btn-secondary">Batal</a>
</form>
<?php include 'partials/footer.php'; ?>
