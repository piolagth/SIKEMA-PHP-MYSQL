<?php include 'koneksi.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Tambah Transaksi</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
</head>
<body class="container mt-4">

<h3>Input Transaksi Harian</h3>

<form method="POST">
    <label>Tanggal</label>
    <input type="date" name="tanggal" class="form-control" required>

    <label class="mt-2">Jenis Transaksi</label>
    <select name="jenis" class="form-control" required>
        <option value="">-- Pilih --</option>
        <option>Pendapatan</option>
        <option>Pengeluaran</option>
        <option>Aset</option>
    </select>

    <label class="mt-2">Kategori</label>
    <input type="text" name="kategori" class="form-control">

    <label class="mt-2">Nominal</label>
    <input type="number" name="nominal" class="form-control" required>

    <label class="mt-2">Keterangan</label>
    <textarea name="keterangan" class="form-control"></textarea>

    <button name="simpan" class="btn btn-primary mt-3">Simpan</button>
</form>

<?php
if (isset($_POST['simpan'])) {
    mysqli_query($koneksi, "INSERT INTO transaksi VALUES (
        NULL,
        '$_POST[tanggal]',
        '$_POST[jenis]',
        '$_POST[kategori]',
        '$_POST[nominal]',
        '$_POST[keterangan]'
    )");
    echo "<div class='alert alert-success mt-3'>Transaksi berhasil disimpan</div>";
}
?>

</body>
</html>
