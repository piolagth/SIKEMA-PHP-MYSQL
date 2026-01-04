<?php
include 'koneksi.php';

// Ambil filter tanggal (jika ada)
$tgl_awal  = $_GET['tgl_awal'] ?? '';
$tgl_akhir = $_GET['tgl_akhir'] ?? '';

$where = "";
if ($tgl_awal && $tgl_akhir) {
    $where = "AND tanggal BETWEEN '$tgl_awal' AND '$tgl_akhir'";
}

// Total pendapatan
$pendapatan = mysqli_fetch_array(
    mysqli_query($koneksi, "SELECT SUM(nominal) AS total 
     FROM transaksi 
     WHERE jenis='Pendapatan' $where")
)['total'] ?? 0;

// Total pengeluaran
$pengeluaran = mysqli_fetch_array(
    mysqli_query($koneksi, "SELECT SUM(nominal) AS total 
     FROM transaksi 
     WHERE jenis='Pengeluaran' $where")
)['total'] ?? 0;

// Laba / Rugi
$laba = $pendapatan - $pengeluaran;
?>

<!DOCTYPE html>
<html>
<head>
    <title>Laporan Laba Rugi</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
</head>
<body class="container mt-4">

<h3>Laporan Laba Rugi</h3>
<p>Periode Keuangan</p>

<!-- FILTER PERIODE -->
<form method="GET" class="row g-2 mb-3">
    <div class="col-md-3">
        <input type="date" name="tgl_awal" class="form-control" value="<?= $tgl_awal; ?>">
    </div>
    <div class="col-md-3">
        <input type="date" name="tgl_akhir" class="form-control" value="<?= $tgl_akhir; ?>">
    </div>
    <div class="col-md-3">
        <button class="btn btn-primary">Tampilkan</button>
        <a href="laporan_laba_rugi.php" class="btn btn-secondary">Reset</a>
    </div>
</form>

<!-- TABEL PENDAPATAN -->
<h5>Pendapatan</h5>
<table class="table table-bordered">
<tr>
    <th>Tanggal</th>
    <th>Kategori</th>
    <th>Nominal</th>
</tr>

<?php
$data = mysqli_query($koneksi, "SELECT * FROM transaksi 
    WHERE jenis='Pendapatan' $where");
while ($d = mysqli_fetch_array($data)) {
?>
<tr>
    <td><?= $d['tanggal']; ?></td>
 <td><?= $d['kategori']; ?></td>
    <td>Rp <?= number_format($d['nominal']); ?></td>
</tr>
<?php } ?>
<tr class="table-success">
    <th colspan="2">Total Pendapatan</th>
    <th>Rp <?= number_format($pendapatan); ?></th>
</tr>
</table>

<!-- TABEL PENGELUARAN -->
<h5>Pengeluaran</h5>
<table class="table table-bordered">
<tr>
    <th>Tanggal</th>
    <th>Kategori</th>
    <th>Nominal</th>
</tr>

<?php
$data = mysqli_query($koneksi, "SELECT * FROM transaksi 
    WHERE jenis='Pengeluaran' $where");
while ($d = mysqli_fetch_array($data)) {
?>
<tr>
    <td><?= $d['tanggal']; ?></td>
    <td><?= $d['kategori']; ?></td>
    <td>Rp <?= number_format($d['nominal']); ?></td>
</tr>
<?php } ?>
<tr class="table-danger">
    <th colspan="2">Total Pengeluaran</th>
    <th>Rp <?= number_format($pengeluaran); ?></th>
</tr>
</table>

<!-- HASIL LABA RUGI -->
<h4 class="<?= $laba >= 0 ? 'text-success' : 'text-danger'; ?>">
    <?= $laba >= 0 ? 'LABA' : 'RUGI'; ?> :
    Rp <?= number_format($laba); ?>
</h4>

<a href="index.php" class="btn btn-secondary mt-3">Kembali ke Dashboard</a>

</body>
</html>