<?php
session_start();
if (!isset($_SESSION['user_nama'])) {
    header('Location: login.php'); // Jika session belum ada, arahkan ke login
    exit;
}
if (isset($_POST['logout'])) {
    session_destroy();
    header('location: login.php');
}
include '../connection.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
     <!-- box icon link -->
     <link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet">
     <link rel="stylesheet" href="../style.css">
    <title>Admin Pannel</title>
</head>
<body>
    <?php include 'admin_header.php'; ?>
    
    <div class="line4"></div>
    <section class="dashboard">
        <div class="box-container">
            <div class="box">
                <?php
                    $result = mysqli_query($conn, "SELECT SUM(total_harga) AS total FROM tbl_order WHERE status_pesanan = 'menunggu_konfirmasi'");
                    $row = mysqli_fetch_assoc($result);
                    $total_menunggu_konfirmasi = $row['total'] ?? 0;
                    
                    ?>
                    <h3>Rp <?php echo number_format($total_menunggu_konfirmasi, 0, ',', '.'); ?>,-</h3>
                    <p>Total menunggu konfirmasi</p>
            </div>
            <div class="box">
                <?php
                    $result2 = mysqli_query($conn, "SELECT SUM(total_harga) AS total FROM tbl_order WHERE status_pesanan = 'pesanan_selesai'");
                    $row2 = mysqli_fetch_assoc($result2);
                    $total_pesanan_selesai = $row2['total'] ?? 0;

                    ?>
                    <h3>Rp <?php echo number_format($total_pesanan_selesai, 0, ',', '.'); ?>,-</h3>
                    <p>Total Pesanan Selesai</p>
            </div>
            <div class="box">
                <?php
                    $select_orders = mysqli_query($conn, "SELECT * FROM tbl_order") or die('query failed');
                    $num_of_orders = mysqli_num_rows($select_orders);
                    ?>
                    <h3> <?php echo  $num_of_orders; ?></h3>
                    <p>Total Pesanan</p>
            </div>
            <div class="box">
                <?php
                    $select_produk= mysqli_query($conn, "SELECT * FROM produk") or die('query failed');
                    $num_of_produk = mysqli_num_rows($select_produk);
                    ?>
                    <h3> <?php echo  $num_of_produk; ?></h3>
                    <p>Total Produk</p>
            </div>
            <div class="box">
                <?php
                    $select_users = mysqli_query($conn, "SELECT * FROM users") or die('query failed');
                    $num_of_users = mysqli_num_rows($select_users);
                    ?>
                    <h3> <?php echo  $num_of_users; ?></h3>
                    <p>Total Admin</p>
            </div>

        </div>

    </section>
    <div class="line2"></div>
    <script src="../script.js"></script>
</body>
</html>
