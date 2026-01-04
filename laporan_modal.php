<?php
include 'koneksi.php';

/* =========================
   FILTER PERIODE
========================= */
$tgl_awal  = $_GET['tgl_awal'] ?? '';
$tgl_akhir = $_GET['tgl_akhir'] ?? '';

$where = '';
if ($tgl_awal && $tgl_akhir) {
    $where = "AND tanggal BETWEEN '$tgl_awal' AND '$tgl_akhir'";
}

/* =========================
   DATA MODAL
========================= */
$modal_awal = 1000000; // modal awal usaha jasa percetakan

/* =========================
   HITUNG LABA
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
?>
<!DOCTYPE html>
<html>
<head>
    <title>Laporan Perubahan Modal | SIKEMA</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
</head>
<body class="container mt-4">

<h3>Laporan Perubahan Modal</h3>

<?php if ($tgl_awal && $tgl_akhir): ?>
<p>Periode <?= date('d M Y', strtotime($tgl_awal)); ?> 
   s.d <?= date('d M Y', strtotime($tgl_akhir)); ?></p>
<?php else: ?>
<p>Periode berjalan</p>
<?php endif; ?>

<table class="table table-bordered w-50">
    <tr>
        <td>Modal Awal</td>
        <td class="text-end">Rp <?= number_format($modal_awal,0,',','.'); ?></td>
    </tr>
    <tr>
        <td>Laba Bersih</td>
        <td class="text-end">Rp <?= number_format($laba,0,',','.'); ?></td>
    </tr>
    <tr>
        <td>Prive</td>
        <td class="text-end">(Rp <?= number_format($prive,0,',','.'); ?>)</td>
    </tr>
    <tr class="table-success">
        <th>Modal Akhir</th>
        <th class="text-end">Rp <?= number_format($modal_akhir,0,',','.'); ?></th>
    </tr>
</table>

<a href="index.php" class="btn btn-secondary">⬅ Kembali ke Dashboard</a>

</body>
</html>