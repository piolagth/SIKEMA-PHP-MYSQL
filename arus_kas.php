<?php
include 'koneksi.php';

/* =========================
   FILTER PERIODE
========================= */
$filter = $_GET['filter'] ?? '';
$where  = '';

if ($filter == 'tanggal') {
    $tgl1 = $_GET['tgl1'] ?? '';
    $tgl2 = $_GET['tgl2'] ?? '';
    if ($tgl1 && $tgl2) {
        $where = "AND tanggal BETWEEN '$tgl1' AND '$tgl2'";
    }
}

if ($filter == 'bulan') {
    $bulan = $_GET['bulan'] ?? '';
    $tahun = $_GET['tahun'] ?? '';
    if ($bulan && $tahun) {
        $where = "AND MONTH(tanggal)='$bulan' AND YEAR(tanggal)='$tahun'";
    }
}

if ($filter == 'tahun') {
    $tahun = $_GET['tahun'] ?? '';
    if ($tahun) {
        $where = "AND YEAR(tanggal)='$tahun'";
    }
}

/* =========================
   KAS AWAL
========================= */
$kas_awal = 1000000; // modal kas awal usaha percetakan

/* =========================
   TOTAL TRANSAKSI
========================= */
// Pendapatan
$qPendapatan = mysqli_query($koneksi,
    "SELECT COALESCE(SUM(nominal),0) AS total
     FROM transaksi
     WHERE jenis='Pendapatan' $where");
$pendapatan = mysqli_fetch_assoc($qPendapatan)['total'];

// Pengeluaran
$qPengeluaran = mysqli_query($koneksi,
    "SELECT COALESCE(SUM(nominal),0) AS total
     FROM transaksi
     WHERE jenis='Pengeluaran' $where");
$pengeluaran = mysqli_fetch_assoc($qPengeluaran)['total'];

// Prive
$qPrive = mysqli_query($koneksi,
    "SELECT COALESCE(SUM(nominal),0) AS total
     FROM transaksi
     WHERE jenis='Prive' $where");
$prive = mysqli_fetch_assoc($qPrive)['total'];

/* =========================
   PERHITUNGAN ARUS KAS
========================= */
$arus_operasi   = $pendapatan - $pengeluaran;
$arus_pendanaan = -$prive;
$kenaikan_kas   = $arus_operasi + $arus_pendanaan;
$kas_akhir      = $kas_awal + $kenaikan_kas;
?>
<!DOCTYPE html>
<html>
<head>
    <title>Laporan Arus Kas | SIKEMA</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
</head>
<body class="container mt-4">

<h3>Laporan Arus Kas</h3>

<table class="table table-bordered w-75">
    <tr class="table-primary">
        <th colspan="2">ARUS KAS DARI AKTIVITAS OPERASI</th>
    </tr>
    <tr>
        <td>Penerimaan dari Jasa Percetakan</td>
        <td class="text-end">Rp <?= number_format($pendapatan,0,',','.'); ?></td>
    </tr>
    <tr>
        <td>Pengeluaran Operasional</td>
        <td class="text-end">(Rp <?= number_format($pengeluaran,0,',','.'); ?>)</td>
    </tr>
    <tr class="table-light">
        <th>Kas Bersih dari Operasi</th>
        <th class="text-end">Rp <?= number_format($arus_operasi,0,',','.'); ?></th>
    </tr>

    <tr class="table-primary">
        <th colspan="2">ARUS KAS DARI AKTIVITAS PENDANAAN</th>
    </tr>
    <tr>
        <td>Prive Pemilik</td>
        <td class="text-end">(Rp <?= number_format($prive,0,',','.'); ?>)</td>
    </tr>
    <tr class="table-light">
        <th>Kas Bersih dari Pendanaan</th>
        <th class="text-end">Rp <?= number_format($arus_pendanaan,0,',','.'); ?></th>
    </tr>

    <tr class="table-success">
        <th>Kenaikan (Penurunan) Kas</th>
        <th class="text-end">Rp <?= number_format($kenaikan_kas,0,',','.'); ?></th>
    </tr>
    <tr>
        <th>Kas Awal</th>
        <th class="text-end">Rp <?= number_format($kas_awal,0,',','.'); ?></th>
    </tr>
    <tr class="table-success">
        <th>Kas Akhir</th>
        <th class="text-end">Rp <?= number_format($kas_akhir,0,',','.'); ?></th>
    </tr>
</table>

<a href="index.php" class="btn btn-secondary">⬅ Kembali ke Dashboard</a>

</body>
</html>