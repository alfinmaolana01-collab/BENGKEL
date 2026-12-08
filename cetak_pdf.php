<?php
use Dompdf\Dompdf;
use Dompdf\Options;

require_once 'koneksi.php';
wajib_login();

$autoload = __DIR__ . '/dompdf/autoload.inc.php';
if (!is_file($autoload)) {
    die('Folder dompdf belum ada. Salin folder "dompdf" dari project_crud ke folder bengkel ini.');
}
require_once $autoload;

$bulan  = $_GET['bulan'] ?? '';
$status = $_GET['status'] ?? '';
$data = ambil_servis($conn, $bulan, $status);

$namaBulan = [1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
$periode = 'Semua periode';
if (preg_match('/^(\d{4})-(\d{2})$/', $bulan, $m) && (int)$m[2] >= 1 && (int)$m[2] <= 12) {
    $periode = $namaBulan[(int)$m[2]] . ' ' . $m[1];
}
$filterStatus = in_array($status, STATUS_SERVIS, true) ? $status : 'Semua status';
$total = array_sum(array_column($data, 'biaya'));

ob_start();
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<style>
    body { font-family: 'DejaVu Sans', sans-serif; font-size: 10px; color: #222; }
    h2 { text-align: center; margin: 0 0 4px; font-size: 16px; }
    .sub { text-align: center; margin-bottom: 14px; font-size: 11px; }
    table { width: 100%; border-collapse: collapse; }
    th, td { border: 1px solid #444; padding: 5px 6px; }
    th { background: #ffc107; }
    thead { display: table-header-group; }
    tr { page-break-inside: avoid; }
    .c { text-align: center; }
    .r { text-align: right; }
    .total td { font-weight: bold; background: #eee; }
    .ttd { margin-top: 18px; font-size: 10px; }
</style>
</head>
<body>
    <h2>LAPORAN SERVIS BENGKEL JAYA MOTOR</h2>
    <div class="sub">Periode: <?= e($periode) ?> &nbsp;|&nbsp; Status: <?= e($filterStatus) ?></div>

    <table>
        <thead>
            <tr>
                <th style="width:4%">No</th>
                <th style="width:10%">Tanggal</th>
                <th style="width:16%">Pelanggan</th>
                <th style="width:11%">Plat</th>
                <th style="width:16%">Kendaraan</th>
                <th>Keluhan</th>
                <th style="width:10%">Status</th>
                <th style="width:12%">Biaya</th>
            </tr>
        </thead>
        <tbody>
        <?php if (!$data): ?>
            <tr><td colspan="8" class="c">Tidak ada data servis untuk filter ini.</td></tr>
        <?php endif; ?>
        <?php foreach ($data as $i => $r): ?>
            <tr>
                <td class="c"><?= $i + 1 ?></td>
                <td class="c"><?= date('d/m/Y', strtotime($r['tanggal_servis'])) ?></td>
                <td><?= e($r['pelanggan']) ?></td>
                <td><?= e($r['plat_nomor']) ?></td>
                <td><?= e($r['merk'] . ' ' . $r['tipe']) ?></td>
                <td><?= e($r['keluhan']) ?></td>
                <td class="c"><?= e($r['status']) ?></td>
                <td class="r"><?= rupiah($r['biaya']) ?></td>
            </tr>
        <?php endforeach; ?>
        <?php if ($data): ?>
            <tr class="total">
                <td colspan="7" class="r">TOTAL BIAYA</td>
                <td class="r"><?= rupiah($total) ?></td>
            </tr>
        <?php endif; ?>
        </tbody>
    </table>

    <div class="ttd">Dicetak oleh <?= e($_SESSION['nama'] ?? '-') ?> pada <?= date('d/m/Y H:i') ?></div>
</body>
</html>
<?php
$html = ob_get_clean();

$options = new Options();
$options->set('defaultFont', 'DejaVu Sans');
$options->set('isRemoteEnabled', false);

$dompdf = new Dompdf($options);
$dompdf->loadHtml($html, 'UTF-8');
$dompdf->setPaper('A4', 'landscape');
$dompdf->render();
$dompdf->stream('laporan-servis.pdf', ['Attachment' => false]);
