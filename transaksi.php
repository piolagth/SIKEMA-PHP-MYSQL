<?php include 'koneksi.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Data Transaksi</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
</head>
<body class="container mt-4">

<h3>Data Transaksi</h3>
<a href="tambah_transaksi.php" class="btn btn-success mb-2">+ Tambah</a>

<table class="table table-bordered">
<tr>
    <th>Tanggal</th>
    <th>Jenis</th>
    <th>Kategori</th>
    <th>Nominal</th>
    <th>Keterangan</th>
    <th>Aksi</th>
</tr>

<?php
$data = mysqli_query($koneksi, "SELECT * FROM transaksi ORDER BY tanggal DESC");
while ($d = mysqli_fetch_array($data)) {
?>
<tr>
    <td><?= $d['tanggal']; ?></td>
    <td><?= $d['jenis']; ?></td>
    <td><?= $d['kategori']; ?></td>
    <td>Rp <?= number_format($d['nominal']); ?></td>
    <td><?= $d['keterangan']; ?></td>
    <td>
        <a href="edit_transaksi.php?id=<?= $d['id']; ?>" class="btn btn-warning btn-sm">Edit</a>
        <a href="hapus_transaksi.php?id=<?= $d['id']; ?>" 
           class="btn btn-danger btn-sm"
           onclick="return confirm('Yakin ingin menghapus transaksi ini?')">
           Hapus
        </a>
    </td>
</tr>
<?php } ?>
</table>

<a href="index.php" class="btn btn-secondary">Kembali ke Dashboard</a>

</body>
</html>
