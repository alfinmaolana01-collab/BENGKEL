<?php
require_once 'koneksi.php';
wajib_login();

// Hapus data (POST + token CSRF)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_cek();
    $id = (int)($_POST['hapus'] ?? 0);
    if ($id === (int)$_SESSION['user_id']) {
        flash('Anda tidak bisa menghapus akun yang sedang dipakai login.', 'danger');
    } else {
        $stmt = $conn->prepare('DELETE FROM users WHERE id = ?');
        $stmt->bind_param('i', $id);
        $stmt->execute();
        flash('User berhasil dihapus.');
    }
    header('Location: user.php');
    exit;
}

// Password tidak ikut diambil/ditampilkan
$data = $conn->query('SELECT id, nama, username, created_at FROM users ORDER BY id')->fetch_all(MYSQLI_ASSOC);

$halaman = 'user';
$judul = 'Data User';
include 'partials/header.php';
?>
<h2>Data User</h2>
<a href="user_form.php" class="btn btn-primary mb-3">Tambah User</a>

<table class="table table-bordered datatable">
    <thead>
        <tr><th>No</th><th>Nama</th><th>Username</th><th>Dibuat</th><th class="no-sort">Aksi</th></tr>
    </thead>
    <tbody>
    <?php foreach ($data as $i => $r): ?>
        <tr>
            <td><?= $i + 1 ?></td>
            <td><?= e($r['nama']) ?></td>
            <td><?= e($r['username']) ?></td>
            <td><?= date('d/m/Y H:i', strtotime($r['created_at'])) ?></td>
            <td class="text-nowrap">
                <a href="user_form.php?id=<?= (int)$r['id'] ?>" class="btn btn-warning btn-sm">Edit</a>
                <form method="post" class="d-inline" onsubmit="return confirm('Hapus user ini?')">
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