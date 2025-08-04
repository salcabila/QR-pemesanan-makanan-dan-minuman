<?php
include '../connection.php';
session_start();

if (!isset($_SESSION['user_nama']) || $_SESSION['user_role'] !== 'manajer') {
    header("Location: ../login.php");
    exit;
}

// Ambil data 5 produk terlaris dari order_detail
$produk_terlaris = mysqli_query($conn, "
    SELECT p.nama, p.image, SUM(od.quantity) AS total_terjual
    FROM order_detail od
    JOIN produk p ON od.produk_id = p.id
    GROUP BY od.produk_id
    ORDER BY total_terjual DESC
    LIMIT 5
");

// Ambil data grafik penjualan harian
$dataChart = mysqli_query($conn, "
    SELECT DATE(tanggal_transaksi) as tgl, SUM(total_harga) as total 
    FROM tbl_order 
    GROUP BY DATE(tanggal_transaksi)
");

$labels = [];
$data = [];
while ($row = mysqli_fetch_assoc($dataChart)) {
    $labels[] = $row['tgl'];
    $data[] = $row['total'];
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Ringkasan Penjualan</title>
    <link rel="stylesheet" href="../style.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>
<?php include 'manajer_header.php'; ?>

<div class="laporan-wrapper">
    <h1 class="title">Ringkasan Penjualan</h1>

    <section class="table-section">
        <h2>Produk Terlaris</h2>
        <table class="laporan-table">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Produk</th>
                    <th>Jumlah Terjual</th>
                </tr>
            </thead>
            <tbody>
                <?php $no = 1; while ($row = mysqli_fetch_assoc($produk_terlaris)) : ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td><?= htmlspecialchars($row['nama']) ?></td>
                    <td><?= $row['total_terjual'] ?></td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </section>

    <section class="chart-section">
        <h2>Grafik Penjualan Harian</h2>
        <canvas id="chartPenjualan" class="chart-area"></canvas>
    </section>
</div>

<script>
const ctx = document.getElementById('chartPenjualan').getContext('2d');
const chart = new Chart(ctx, {
    type: 'line',
    data: {
        labels: <?= json_encode($labels); ?>,
        datasets: [{
            label: 'Total Penjualan (Rp)',
            data: <?= json_encode($data); ?>,
            backgroundColor: 'rgba(75, 192, 192, 0.2)',
            borderColor: 'rgba(75, 192, 192, 1)',
            fill: true,
            tension: 0.3
        }]
    },
    options: {
        responsive: true,
        scales: {
            y: {
                beginAtZero: true,
                ticks: {
                    callback: value => 'Rp ' + value.toLocaleString('id-ID')
                }
            }
        }
    }
});
</script>
<script src="../script.js"></script>
</body>
</html>
