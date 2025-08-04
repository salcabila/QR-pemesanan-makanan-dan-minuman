<?php
include '../connection.php';

$jenis = $_POST['jenis'] ?? '';
$tanggal = $_POST['tanggal'] ?? '';
$whereClause = "";

if ($jenis == 'hari') {
    $whereClause = "WHERE DATE(tanggal_transaksi) = '$tanggal'";
} elseif ($jenis == 'bulan') {
    $whereClause = "WHERE MONTH(tanggal_transaksi) = MONTH('$tanggal') AND YEAR(tanggal_transaksi) = YEAR('$tanggal')";
} elseif ($jenis == 'tahun') {
    $whereClause = "WHERE YEAR(tanggal_transaksi) = YEAR('$tanggal')";
}

header("Content-Type: application/vnd.ms-word");
header("Content-Disposition: attachment; filename=laporan_penjualan.doc");

echo "<h2>Laporan Penjualan</h2>";
echo "<table border='1' cellspacing='0' cellpadding='5'>";
echo "<tr><th>No</th><th>Nama Pemesan</th><th>Tanggal</th><th>Total Harga</th><th>Status</th></tr>";

$query = mysqli_query($conn, "SELECT * FROM tbl_order $whereClause ORDER BY tanggal_transaksi DESC");
$no = 1;
$total = 0;
while ($row = mysqli_fetch_assoc($query)) {
    echo "<tr>";
    echo "<td>{$no}</td>";
    echo "<td>{$row['nama']}</td>";
    echo "<td>".date('d-m-Y', strtotime($row['tanggal_transaksi']))."</td>";
    echo "<td>Rp ".number_format($row['total_harga'], 0, ',', '.')."</td>";
    echo "<td>{$row['status_pesanan']}</td>";
    echo "</tr>";
    $total += $row['total_harga'];
    $no++;
}
echo "<tr><td colspan='3'><b>Total</b></td><td colspan='2'><b>Rp ".number_format($total, 0, ',', '.')."</b></td></tr>";
echo "</table>";
?>
