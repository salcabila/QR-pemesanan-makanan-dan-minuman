<?php
include '../connection.php';
session_start();

if (!isset($_SESSION['user_nama'])) {
    header('Location: login.php'); // Redirect ke login jika belum login
    exit;
}

$whereClause = "";
if (isset($_POST['filter'])) {
    $jenis = $_POST['jenis'];
    $tanggal = $_POST['tanggal'];
    if ($jenis == 'hari') {
        $whereClause = "WHERE DATE(tanggal_transaksi) = '$tanggal'";
    } elseif ($jenis == 'bulan') {
        $whereClause = "WHERE MONTH(tanggal_transaksi) = MONTH('$tanggal') AND YEAR(tanggal_transaksi) = YEAR('$tanggal')";
    } elseif ($jenis == 'tahun') {
        $whereClause = "WHERE YEAR(tanggal_transaksi) = YEAR('$tanggal')";
    }
}

$query = mysqli_query($conn, "SELECT * FROM tbl_order $whereClause ORDER BY tanggal_transaksi DESC");

$dataChart = mysqli_query($conn, "
    SELECT DATE(tanggal_transaksi) as tgl, SUM(total_harga) as total 
    FROM tbl_order 
    $whereClause 
    GROUP BY DATE(tanggal_transaksi)
");

$labels = [];
$data = [];
while ($row = mysqli_fetch_assoc($dataChart)) {
    $labels[] = $row['tgl'];
    $data[] = $row['total'];
}
if (isset($_POST['logout'])) {
    session_destroy();
    header('location: login.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <title>Laporan Penjualan</title>
    <link rel="stylesheet" href="../style.css" />
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>
<?php include 'admin_header.php'; ?>
<div class="laporan-wrapper">
    <h1 class="title">Laporan Penjualan</h1>

    <section class="filter-section">
        <form method="post" class="filter-form">
            <div class="input-group">
                <label for="jenis">Filter Berdasarkan</label>
                <select name="jenis" id="jenis" required>
                    <option value="" disabled selected>Pilih filter</option>
                    <option value="hari">Per Hari</option>
                    <option value="bulan">Per Bulan</option>
                    <option value="tahun">Per Tahun</option>
                </select>
            </div>
            <div class="input-group">
                <label for="tanggal">Tanggal</label>
                <input type="date" name="tanggal" id="tanggal" required />
            </div>
            <button type="submit" name="filter" class="btn-submit">Tampilkan</button>
        </form>
    </section>

    <section class="table-section">
    <div class="table-responsive">
        <table class="laporan-table" cellpadding="0" cellspacing="0" border="0">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Pemesan</th>
                    <th>Tanggal</th>
                    <th>Total Harga</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                $no = 1; 
                $total_semua = 0; 
                while($row = mysqli_fetch_assoc($query)) : ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td><?= htmlspecialchars($row['nama']) ?></td>
                    <td><?= date('d-m-Y', strtotime($row['tanggal_transaksi'])) ?></td>
                    <td>Rp <?= number_format($row['total_harga'], 0, ',', '.') ?></td>
                    <td><?= htmlspecialchars($row['status_pesanan']) ?></td>
                </tr>
                <?php 
                $total_semua += $row['total_harga']; 
                endwhile; ?>
            </tbody>
            <tfoot>
                <tr>
                    <td colspan="3" class="total-label">Total</td>
                    <td colspan="2" class="total-value">Rp <?= number_format($total_semua, 0, ',', '.') ?></td>
                </tr>
            </tfoot>
        </table>
    </section>

    <section class="chart-section">
        <canvas id="chartPenjualan" class="chart-area"></canvas>
    </section>
</div>

<script>
const ctx = document.getElementById('chartPenjualan').getContext('2d');
const chart = new Chart(ctx, {
    type: 'bar',
    data: {
        labels: <?= json_encode($labels); ?>,
        datasets: [{
            label: 'Total Penjualan (Rp)',
            data: <?= json_encode($data); ?>,
            backgroundColor: 'rgba(143, 241, 228, 0.8)',
            borderRadius: 6,
            borderSkipped: false
        }]
    },
    options: {
        responsive: true,
        plugins: {
            legend: { display: false },
            tooltip: { enabled: true }
        },
        scales: {
            y: {
                beginAtZero: true,
                ticks: {
                    callback: value => 'Rp ' + value.toLocaleString('id-ID'),
                    stepSize: 50000
                }
            }
        }
    }
});
</script>
</body>
</html>
