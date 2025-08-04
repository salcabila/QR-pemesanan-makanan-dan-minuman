<?php
session_start();
include '../connection.php';

if (!isset($_SESSION['user_nama'])) {
    header('Location: login.php'); // Redirect ke login jika belum login
    exit;
}

// Proses update status pesanan
if (isset($_POST['order_id'], $_POST['status_pesanan'])) {
    $order_id = intval($_POST['order_id']);
    $status_pesanan = mysqli_real_escape_string($conn, $_POST['status_pesanan']);

    // Update status dulu
    mysqli_query($conn, "UPDATE tbl_order SET status_pesanan='$status_pesanan' WHERE id=$order_id") or die(mysqli_error($conn));

    // Jika status menjadi "pesanan_selesai", hapus dari database
    if ($status_pesanan === 'pesanan_selesai') {
        mysqli_query($conn, "DELETE FROM tbl_order WHERE id=$order_id") or die(mysqli_error($conn));
    }

    header("Location: admin_order.php");
    exit;
}


// Proses hapus order
if (isset($_POST['delete_order_id'])) {
    $delete_order_id = intval($_POST['delete_order_id']);
    mysqli_query($conn, "DELETE FROM tbl_order WHERE id=$delete_order_id") or die(mysqli_error($conn));
    header("Location: admin_order.php");
    exit;
}
if (isset($_POST['logout'])) {
    session_destroy();
    header('location: login.php');
    exit;
}

include 'admin_header.php';
?>

<div class="admin-container">
<h1 class="title">Daftar Pesanan</h1>
    <div class="table-responsive"></div>
    <table class="admin-table">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama</th>
                <th>Meja</th>
                <th>Total Produk</th>
                <th>Total Harga</th>
                <th>Metode</th>
                <th>Bukti Pembayaran</th>
                <th>Status</th>
                <th>Tanggal</th>
                <th>Detail</th>
                <th>Status Pembayaran</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $no = 1;
$select_orders = mysqli_query($conn, "SELECT * FROM tbl_order ORDER BY id DESC") or die(mysqli_error($conn));
if (mysqli_num_rows($select_orders) > 0) {
    while ($row = mysqli_fetch_assoc($select_orders)) {
        echo "<tr>";
        echo "<td>" . $no++ . "</td>";
        echo "<td>" . htmlspecialchars($row['nama']) . "</td>";
        echo "<td>" . htmlspecialchars($row['meja']) . "</td>";
        echo "<td>" . $row['total_produk'] . "</td>";
        echo "<td>Rp " . number_format($row['total_harga'], 0, ',', '.') . "</td>";
        echo "<td>" . htmlspecialchars($row['metode_pembayaran']) . "</td>";

        echo "<td>";
        if (!empty($row['bukti_pembayaran'])) {
            echo "<a href='../image/{$row['bukti_pembayaran']}' target='_blank'>
                                <img src='../image/{$row['bukti_pembayaran']}' style='max-width:80px; max-height:80px; cursor:pointer;' alt='Bukti'>
                              </a>";
        } else {
            echo "-";
        }
        echo "</td>";

        echo "<td>
            <form method='post' action='admin_order.php'>
            <input type='hidden' name='order_id' value='{$row['id']}'>";
        if ($row['status_pesanan'] === 'sedang_dibuat') {
            echo "<select name='status_pesanan' onchange='this.form.submit()'>
                    <option value='sedang_dibuat' selected>Sedang Dibuat</option>
                    <option value='pesanan_selesai'>Selesai</option>
                </select>";
        } elseif ($row['status_pesanan'] === 'pesanan_selesai') {
            echo "Selesai";
        } else {
            echo htmlspecialchars(str_replace('_', ' ', $row['status_pesanan']));
        }
        echo "</form></td>";


        echo "<td>" . htmlspecialchars($row['tanggal_transaksi']) . "</td>";
        echo "<td><a href='detailpesanan.php?order_id={$row['id']}' class='btn-detail'>Detail</a></td>";
        echo "<td>";
        if ($row['status_pembayaran'] === 'dibayar') {
            echo "Selesai";
        } elseif ($row['status_pembayaran'] === 'menunggu') {
            echo "Menunggu Pembayaran";
        } else {
            echo htmlspecialchars($row['status_pembayaran'] ?? '-');
        }
        echo "</td>";

        
        echo "<td>
                        <form method='post' action='admin_order.php' onsubmit='return confirm(\"Yakin ingin menghapus pesanan ini?\");'>
                            <input type='hidden' name='delete_order_id' value='{$row['id']}'>
                            <button type='submit' class='btn-hapus'>Hapus</button>
                        </form>
                    </td>";
        echo "</tr>";
    }
} else {
    echo "<tr><td colspan='11' class='empty'>Belum ada pesanan.</td></tr>";
}
?>
        </tbody>
    </table>
    </div>
</div>

<link rel="stylesheet" href="style.css">
