<?php
include 'koneksi.php';

$data = mysqli_query($koneksi, "
    SELECT 
        SUM(CASE WHEN jenis='Pendapatan' THEN nominal ELSE 0 END) AS total_pendapatan,
        SUM(CASE WHEN jenis='Pengeluaran' THEN nominal ELSE 0 END) AS total_pengeluaran
    FROM transaksi
");

$hasil = mysqli_fetch_assoc($data);

$pendapatan  = $hasil['total_pendapatan'] ?? 0;
$pengeluaran = $hasil['total_pengeluaran'] ?? 0;
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard | SIKEMA - Jasa Percetakan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>

<body class="bg-light">

<div class="container mt-4">

    <!-- HEADER -->
    <div class="card shadow-sm mb-4">
        <div class="card-body text-center">
            <h3 class="mb-1">SIKEMA</h3>
            <p class="text-muted mb-0">
                Sistem Informasi Keuangan Manajemen  
                <br>Usaha Jasa Percetakan
            </p>
        </div>
    </div>

<!-- GRAFIK RINGKASAN -->
<div class="card shadow-sm mb-4">
    <div class="card-body">
        <h5 class="text-center mb-3">Ringkasan Pendapatan dan Pengeluaran</h5>
        <canvas id="grafikKeuangan" height="100"></canvas>
    </div>
</div>

    <!-- MENU UTAMA -->
    <div class="row g-3">

        <!-- TRANSAKSI -->
        <div class="col-md-4">
            <div class="card shadow-sm h-100">
                <div class="card-body">
                    <h5>📑 Transaksi</h5>
                    <p class="text-muted small">
                        Input pendapatan dan pengeluaran jasa percetakan
                    </p>
                    <a href="transaksi.php" class="btn btn-primary w-100">
                        Kelola Transaksi
                    </a>
                </div>
            </div>
        </div>

        <!-- ARUS KAS -->
        <div class="col-md-4">
            <div class="card shadow-sm h-100">
                <div class="card-body">
                    <h5>💰 Arus Kas</h5>
                    <p class="text-muted small">
                        Laporan kas masuk dan kas keluar
                    </p>
                    <a href="arus_kas.php" class="btn btn-success w-100">
                        Lihat Arus Kas
                    </a>
                </div>
            </div>
        </div>

        <!-- LABA RUGI -->
        <div class="col-md-4">
            <div class="card shadow-sm h-100">
                <div class="card-body">
                    <h5>📊 Laporan Laba Rugi</h5>
                    <p class="text-muted small">
                        Menghitung keuntungan usaha percetakan
                    </p>
                    <a href="laporan_laba_rugi.php" class="btn btn-warning w-100">
                        Lihat Laba Rugi
                    </a>
                </div>
            </div>
        </div>

        <!-- MODAL -->
        <div class="col-md-4">
            <div class="card shadow-sm h-100">
                <div class="card-body">
                    <h5>🏦 Laporan Modal</h5>
                    <p class="text-muted small">
                        Perubahan modal pemilik usaha
                    </p>
                    <a href="laporan_modal.php" class="btn btn-info w-100 text-white">
                        Lihat Modal
                    </a>
                </div>
            </div>
        </div>

        <!-- NERACA -->
        <div class="col-md-4">
            <div class="card shadow-sm h-100">
                <div class="card-body">
                    <h5>📘 Neraca</h5>
                    <p class="text-muted small">
                        Posisi keuangan usaha
                    </p>
                    <a href="neraca.php" class="btn btn-secondary w-100">
                        Lihat Neraca
                    </a>
                </div>
            </div>
        </div>

        <!-- REKAP BULANAN -->
        <div class="col-md-4">
            <div class="card shadow-sm h-100">
                <div class="card-body">
                    <h5>🗓 Rekap Bulanan</h5>
                    <p class="text-muted small">
                        Ringkasan keuangan per bulan
                    </p>
                    <a href="rekap_bulanan.php" class="btn btn-dark w-100">
                        Lihat Rekap
                    </a>
                </div>
            </div>
        </div>

    </div>

    <script>
const ctx = document.getElementById('grafikKeuangan').getContext('2d');
new Chart(ctx, {
    type: 'bar',
    data: {
        labels: ['Pendapatan', 'Pengeluaran'],
        datasets: [{
            label: 'Total (Rp)',
            data: [
                <?= $pendapatan ?>,
                <?= $pengeluaran ?>
            ],
            backgroundColor: [
                'rgba(25, 135, 84, 0.7)',
                'rgba(220, 53, 69, 0.7)'
            ]
        }]
    },
    options: {
        responsive: true,
        plugins: {
            legend: { display: false },
    tooltip: {
        callbacks: {
            label: function(context) {
                return 'Rp ' + context.raw.toLocaleString('id-ID');
            }
        }
    }
        },
        scales: {
            y: {
                beginAtZero: true,
                ticks: {
                    callback: function(value){
                        return 'Rp' + value.toLocaleString('id-ID');
                    }
                }
            }
        }
    }
});
</script>

    <!-- FOOTER -->
    <div class="text-center mt-4 text-muted small">
        © <?= date('Y'); ?> SIKEMA | Jasa Percetakan
    </div>

</div>

</body>
</html>