<?php
include 'koneksi.php';

// ambil tahun (default tahun ini)
$tahun = $_GET['tahun'] ?? date('Y');

// query rekap bulanan
$query = mysqli_query($koneksi, "
    SELECT 
        MONTH(tanggal) AS bulan,
        SUM(CASE WHEN jenis='Pendapatan' THEN nominal ELSE 0 END) AS pendapatan,
        SUM(CASE WHEN jenis='Pengeluaran' THEN nominal ELSE 0 END) AS pengeluaran
    FROM transaksi
    WHERE YEAR(tanggal) = '$tahun'
    GROUP BY MONTH(tanggal)
    ORDER BY MONTH(tanggal)
");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Rekap Bulanan | SIKEMA</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
</head>
<body class="container mt-4">

<h3>Rekap Keuangan Bulanan</h3>

<!-- FILTER TAHUN -->
<form method="get" class="mb-3">
    <div class="row g-2">
        <div class="col-md-3">
            <input type="number" name="tahun" class="form-control" value="<?= $tahun; ?>" placeholder="Tahun">
        </div>
        <div class="col-md-2">
            <button class="btn btn-primary">Tampilkan</button>
        </div>
    </div>
</form>

<table class="table table-bordered table-striped">
    <thead class="table-light">
        <tr>
            <th>Bulan</th>
            <th>Pendapatan</th>
            <th>Pengeluaran</th>
            <th>Laba / Rugi</th>
            <th>Status</th>
        </tr>
    </thead>
    <tbody>
    <?php 
    if (mysqli_num_rows($query) == 0) {
        echo "<tr><td colspan='5' class='text-center'>Tidak ada data</td></tr>";
    }
    while ($d = mysqli_fetch_assoc($query)) {
        $laba = $d['pendapatan'] - $d['pengeluaran'];
    ?>
        <tr>
            <td><?= date('F', mktime(0,0,0,$d['bulan'],1)); ?></td>
            <td>Rp <?= number_format($d['pendapatan'],0,',','.'); ?></td>
            <td>Rp <?= number_format($d['pengeluaran'],0,',','.'); ?></td>
            <td>Rp <?= number_format($laba,0,',','.'); ?></td>
            <td>
                <span class="badge <?= $laba >= 0 ? 'bg-success' : 'bg-danger'; ?>">
                    <?= $laba >= 0 ? 'Untung' : 'Rugi'; ?>
                </span>
            </td>
        </tr>
    <?php } ?>
    </tbody>
</table>

<a href="index.php" class="btn btn-secondary">⬅ Kembali ke Dashboard</a>

</body>
</html>