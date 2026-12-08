<?php
require_once '../koneksi.php';

if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    exit('Sesi berakhir, silakan login ulang.');
}

$data = $conn->query('SELECT id, nama, username, created_at FROM users ORDER BY id')->fetch_all(MYSQLI_ASSOC);

foreach ($data as $i => $r): ?>
<tr>
    <td><?= $i + 1 ?></td>
    <td><?= e($r['nama']) ?></td>
    <td><?= e($r['username']) ?></td>
    <td><?= date('d/m/Y H:i', strtotime($r['created_at'])) ?></td>
    <td class="text-nowrap">
        <a href="user_form.php?id=<?= (int)$r['id'] ?>" class="btn btn-warning btn-sm">Edit</a>
        <?php if ((int)$r['id'] !== (int)$_SESSION['user_id']): ?>
        <form method="post" action="user.php" class="d-inline" onsubmit="return confirm('Hapus user ini?')">
            <?= csrf_field() ?>
            <input type="hidden" name="hapus" value="<?= (int)$r['id'] ?>">
            <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
        </form>
        <?php endif; ?>
    </td>
</tr>
<?php endforeach;