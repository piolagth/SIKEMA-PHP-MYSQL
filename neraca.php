<?php
include 'koneksi.php';

/* =========================
   PERIODE
========================= */
$tgl_awal  = $_GET['tgl_awal'] ?? '';
$tgl_akhir = $_GET['tgl_akhir'] ?? '';

$where = '';
if ($tgl_awal && $tgl_akhir) {
    $where = "AND tanggal BETWEEN '$tgl_awal' AND '$tgl_akhir'";
}

/* =========================
   MODAL AWAL
========================= */
$modal_awal = 1000000; // modal awal usaha jasa percetakan

/* =========================
   LABA RUGI
========================= */
$qPendapatan = mysqli_query($koneksi,
    "SELECT COALESCE(SUM(nominal),0) AS total 
     FROM transaksi 
     WHERE jenis='Pendapatan' $where");
$pendapatan = mysqli_fetch_assoc($qPendapatan)['total'];

$qPengeluaran = mysqli_query($koneksi,
    "SELECT COALESCE(SUM(nominal),0) AS total 
     FROM transaksi 
     WHERE jenis='Pengeluaran' $where");
$pengeluaran = mysqli_fetch_assoc($qPengeluaran)['total'];

$laba = $pendapatan - $pengeluaran;

/* =========================
   PRIVE
========================= */
$qPrive = mysqli_query($koneksi,
    "SELECT COALESCE(SUM(nominal),0) AS total 
     FROM transaksi 
     WHERE jenis='Prive' $where");
$prive = mysqli_fetch_assoc($qPrive)['total'];

/* =========================
   MODAL AKHIR
========================= */
$modal_akhir = $modal_awal + $laba - $prive;

/* =========================
   NERACA
========================= */
$kas = $modal_akhir;
$liabilitas = 0;
?>
<!DOCTYPE html>
<html>
<head>
    <title>Laporan Neraca | SIKEMA</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
</head>
<body class="container mt-4">

<h3>Laporan Neraca</h3>

<?php if ($tgl_awal && $tgl_akhir): ?>
<p>Per <?= date('d M Y', strtotime($tgl_akhir)); ?></p>
<?php else: ?>
<p>Per <?= date('d F Y'); ?></p>
<?php endif; ?>

<div class="row mt-4">
    <!-- ASET -->
    <div class="col-md-6">
        <h5>ASET</h5>
        <table class="table table-bordered">
            <tr>
                <th>Kas</th>
                <td class="text-end">Rp <?= number_format($kas,0,',','.'); ?></td>
            </tr>
            <tr class="table-light">
                <th>Total Aset</th>
                <th class="text-end">Rp <?= number_format($kas,0,',','.'); ?></th>
            </tr>
        </table>
    </div>

    <!-- LIABILITAS & MODAL -->
    <div class="col-md-6">
        <h5>LIABILITAS & MODAL</h5>
        <table class="table table-bordered">
            <tr>
                <th>Liabilitas</th>
                <td class="text-end">Rp <?= number_format($liabilitas,0,',','.'); ?></td>
            </tr>
            <tr>
                <th>Modal Akhir</th>
                <td class="text-end">Rp <?= number_format($modal_akhir,0,',','.'); ?></td>
            </tr>
            <tr class="table-light">
                <th>Total</th>
                <th class="text-end">
                    Rp <?= number_format($liabilitas + $modal_akhir,0,',','.'); ?>
                </th>
            </tr>
        </table>
    </div>
</div>

<div class="alert alert-success mt-3">
    <strong>Balance:</strong> Total Aset = Total Liabilitas + Modal
</div>

<a href="index.php" class="btn btn-secondary">⬅ Kembali ke Dashboard</a>

</body>
</html>