<?php
include '../connection.php';

// Validasi ID pesanan
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    echo "ID pesanan tidak valid.";
    exit;
}

$order_id = (int)$_GET['id'];

// Ambil data pesanan
$order_query = mysqli_query($conn, "SELECT * FROM tbl_order WHERE id = $order_id");
if (mysqli_num_rows($order_query) === 0) {
    echo "Pesanan tidak ditemukan.";
    exit;
}
$order = mysqli_fetch_assoc($order_query);

// Ambil detail produk
$produk_query = mysqli_query($conn, "
    SELECT od.*, p.tipe 
    FROM order_detail od
    LEFT JOIN produk p ON od.produk_id = p.id
    WHERE od.order_id = $order_id
");

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Struk Pembayaran</title>
    <style>
        body {
            font-family: 'Courier New', monospace;
            max-width: 300px;
            margin: auto;
            font-size: 14px;
            padding: 10px;
        }
        h2 {
            text-align: center;
        }
        .line {
            border-top: 1px dashed #000;
            margin: 10px 0;
        }
        .total {
            font-weight: bold;
            font-size: 16px;
        }
        .center {
            text-align: center;
        }
        @media print {
            .no-print {
                display: none;
            }
        }
    </style>
</head>
<body>

<h2>Pondok Unggang</h2>
<p class="center">Jl. Contoh No.1, Palembang</p>
<div class="line"></div>

<p><strong>Tanggal:</strong> <?= htmlspecialchars($order['tanggal_transaksi']) ?></p>
<p><strong>Nama:</strong> <?= htmlspecialchars($order['nama']) ?></p>
<p><strong>Meja:</strong> <?= htmlspecialchars($order['meja']) ?></p>

<div class="line"></div>
<table style="width:100%;">
    <?php
    $total = 0;
    $no = 1;
    while ($item = mysqli_fetch_assoc($produk_query)) {
        $nama_produk = htmlspecialchars($item['nama_produk']);
        if ($item['tipe'] === 'addon') {
            $nama_produk .= " (add-on)";
        }
        echo "<tr><td>{$no}. {$nama_produk}</td><td style='text-align:right;'>x{$item['quantity']}</td></tr>";
        $no++;
    }
    ?>
</table>

<div class="line"></div>
<p class="total">Total: Rp <?= number_format($order['total_harga'], 0, ',', '.') ?></p>
<p>Metode: <?= htmlspecialchars($order['metode_pembayaran']) ?></p>
<p>Status: <?= htmlspecialchars($order['status_pembayaran'] ?? '-') ?></p>

<div class="line"></div>
<p class="center">Terima kasih atas kunjungannya!</p>

<div class="no-print center">
    <button onclick="window.print()">🖨️ Cetak</button>
    <br><br>
    <a href="admin_kasir.php">← Kembali</a>
</div>

</body>
</html>
