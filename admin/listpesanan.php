<?php
include '../connection.php';
include 'admin_header.php';

// Validasi parameter order_id
if (!isset($_GET['order_id']) || !is_numeric($_GET['order_id'])) {
    echo "<p class='error'>ID pesanan tidak valid.</p>";
    exit;
}

$order_id = (int) $_GET['order_id'];

// Ambil data pesanan
$order_query = mysqli_query($conn, "SELECT * FROM tbl_order WHERE id = '$order_id'") or die(mysqli_error($conn));
if (mysqli_num_rows($order_query) == 0) {
    echo "<p class='error'>Pesanan tidak ditemukan.</p>";
    exit;
}
$order = mysqli_fetch_assoc($order_query);
?>

<div class="listpesanan-container">
    <h2>Detail Pesanan</h2>

    <div class="order-info">
        <p><strong>Nama:</strong> <?= htmlspecialchars($order['nama']) ?></p>
        <p><strong>Meja:</strong> <?= htmlspecialchars($order['meja']) ?></p>
        <p><strong>Total Produk:</strong> <?= htmlspecialchars($order['total_produk']) ?></p>
        <p><strong>Total Harga:</strong> Rp <?= number_format($order['total_harga'], 0, ',', '.') ?></p>
        <p><strong>Metode Pembayaran:</strong> <?= htmlspecialchars($order['metode_pembayaran']) ?></p>
        <p><strong>Status:</strong> <?= htmlspecialchars($order['status_pembayaran']) ?></p>
        <p><strong>Tanggal:</strong> <?= htmlspecialchars($order['tanggal_transaksi']) ?></p>
        <p><strong>Bukti Pembayaran:</strong><br>
            <?php if (!empty($order['bukti_pembayaran'])): ?>
                <a href="../image/<?= $order['bukti_pembayaran'] ?>" target="_blank">
                    <img src="../image/<?= $order['bukti_pembayaran'] ?>" class="bukti-image" alt="Bukti">
                </a>
            <?php else: ?>
                Tidak ada bukti.
            <?php endif; ?>
        </p>
    </div>

    <h3>Produk yang Dipesan</h3>
    <table class="produk-table">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Produk</th>
                <th>Jumlah</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $detail_query = mysqli_query($conn, "
            SELECT od.*, p.tipe 
            FROM order_detail od 
            LEFT JOIN produk p ON od.produk_id = p.id 
            WHERE od.order_id = '$order_id'
        ") or die(mysqli_error($conn));
        
            if (mysqli_num_rows($detail_query) > 0) {
                $no = 1;
                while ($detail = mysqli_fetch_assoc($detail_query)) {
                    echo "<tr>";
                    echo "<td>" . $no++ . "</td>";
                    $nama_produk = htmlspecialchars($detail['nama_produk']);
                    if ($detail['tipe'] === 'addon') {
                        $nama_produk .= " <span style='color:#888;font-size:0.9em;'>(add-on)</span>";
                    }
                    echo "<td>$nama_produk</td>";

                    echo "<td>" . $detail['quantity'] . "</td>";
                    echo "</tr>";
                }
            } else {
                echo "<tr><td colspan='3' class='empty'>Tidak ada detail produk.</td></tr>";
            }
            ?>
        </tbody>
    </table>
</div>

<link rel="stylesheet" href="listpesanan.css">
