<?php
include 'koneksi.php';

$id = $_GET['id'];
$data = mysqli_fetch_array(
    mysqli_query($koneksi, "SELECT * FROM transaksi WHERE id='$id'")
);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Transaksi</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
</head>
<body class="container mt-4">

<h3>Edit Transaksi</h3>

<form method="POST">
    <label>Tanggal</label>
    <input type="date" name="tanggal" class="form-control" value="<?= $data['tanggal']; ?>" required>

    <label class="mt-2">Jenis</label>
    <select name="jenis" class="form-control" required>
        <option <?= $data['jenis']=='Pendapatan'?'selected':''; ?>>Pendapatan</option>
        <option <?= $data['jenis']=='Pengeluaran'?'selected':''; ?>>Pengeluaran</option>
        <option <?= $data['jenis']=='Aset'?'selected':''; ?>>Aset</option>
    </select>

    <label class="mt-2">Kategori</label>
    <input type="text" name="kategori" class="form-control" value="<?= $data['kategori']; ?>">

    <label class="mt-2">Nominal</label>
    <input type="number" name="nominal" class="form-control" value="<?= $data['nominal']; ?>" required>

    <label class="mt-2">Keterangan</label>
    <textarea name="keterangan" class="form-control"><?= $data['keterangan']; ?></textarea>

    <button name="update" class="btn btn-primary mt-3">Update</button>
    <a href="transaksi.php" class="btn btn-secondary mt-3">Batal</a>
</form>

<?php
if (isset($_POST['update'])) {
    mysqli_query($koneksi, "UPDATE transaksi SET
        tanggal='$_POST[tanggal]',
        jenis='$_POST[jenis]',
        kategori='$_POST[kategori]',
        nominal='$_POST[nominal]',
        keterangan='$_POST[keterangan]'
        WHERE id='$id'
    ");

    echo "<script>
        alert('Data berhasil diupdate');
        window.location='transaksi.php';
    </script>";
}
?>

</body>
</html>