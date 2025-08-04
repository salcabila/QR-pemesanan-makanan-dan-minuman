<?php
include 'connection.php';
session_start();
if (!isset($_SESSION['user_nama']) || $_SESSION['user_role'] !== 'dapur') {
    header('Location: ../login/login.php');
    exit;
}

// Update status pesanan jika tombol dipencet
if (isset($_POST['tandai_dimasak'])) {
    $order_id = $_POST['order_id'];

    // Update status_pesanan menjadi 'Dimasak'
    $update = mysqli_query($conn, "UPDATE tbl_order SET status_pesanan = 'sedang_dibuat' WHERE id = '$order_id'");

    if ($update) {
        echo "<script>alert('Pesanan ditandai sedang dimasak!'); window.location.href='dapur.php';</script>";
    } else {
        echo "<script>alert('Gagal update status!');</script>";
    }
}

// Ambil semua pesanan dengan status belum selesai
$select_orders = mysqli_query($conn, "SELECT * FROM tbl_order WHERE status_pesanan != 'pesanan_selesai' ORDER BY id DESC");

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Halaman Dapur</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .order-box {
            border: 1px solid #ccc;
            padding: 1rem;
            margin: 1rem 0;
            border-radius: 10px;
            background-color: #f9f9f9;
        }
        .order-box h4 {
            margin: 0.2rem 0;
        }
        .btn {
            padding: 0.5rem 1rem;
            background: #27ae60;
            color: #fff;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            margin-top: 1rem;
            display: inline-block;
        }
        .produk-table {
            width: 50%;
            border-collapse: collapse;
            margin-top: 1rem;
        }
        .produk-table th, .produk-table td {
            border: 1px solid #ccc;
            padding: 0.5rem;
            text-align: left;
        }
        .produk-table th {
            background-color: #eee;
        }
        .addon {
            color: #888;
            font-size: 0.9em;
        }
    </style>
</head>
<body>
    <h2 style="text-align:center;">Halaman Dapur - Pesanan Masuk</h2>

    <div class="container">
        <?php while ($row = mysqli_fetch_assoc($select_orders)) { ?>
            <?php if ($row['status_pesanan'] !== 'Selesai') { ?>
                <div class="order-box">
                    <h4><strong>Nama:</strong> <?= htmlspecialchars($row['nama']) ?></h4>
                    <h4><strong>No. Meja:</strong> <?= htmlspecialchars($row['meja']) ?></h4>
                    <h4><strong>Status:</strong> <?= $row['status_pesanan'] ?? 'Pending' ?></h4>

                    <h4><strong>Detail Pesanan:</strong></h4>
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
                            $order_id = $row['id'];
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
                                        $nama_produk .= " <span class='addon'>(add-on)</span>";
                                    }
                                    echo "<td>$nama_produk</td>";
                                    echo "<td>{$detail['quantity']}</td>";
                                    echo "</tr>";
                                }
                            } else {
                                echo "<tr><td colspan='3'>Tidak ada produk.</td></tr>";
                            }
                            ?>
                        </tbody>
                    </table>

                    <form method="POST" action="">
                        <input type="hidden" name="order_id" value="<?= $row['id']; ?>">
                        <button type="submit" name="tandai_dimasak" class="btn">Tandai Sudah Dimasak</button>
                    </form>
                </div>
            <?php } ?>
        <?php } ?>
    </div>
</body>
</html>
