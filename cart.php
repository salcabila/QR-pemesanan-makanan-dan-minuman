
<?php
session_start();
$session_id = session_id();
include 'connection.php';



// Tampilkan pesan jika ada, lalu hapus dari session
if (isset($_SESSION['message'])) {
    $message = $_SESSION['message'];
    unset($_SESSION['message']);
}

// Update quantity produk
if (isset($_POST['update_qty_btn'])) {
    $update_qty_id = $_POST['update_qty_id'];
    $update_value = $_POST['update_qty'];

    // Escape untuk keamanan
    $update_qty_id = mysqli_real_escape_string($conn, $update_qty_id);
    $update_value = mysqli_real_escape_string($conn, $update_value);

    $update_query = mysqli_query($conn, "UPDATE cart SET quantity = '$update_value' WHERE id='$update_qty_id'") or die('query failed');
    if ($update_query) {
        header('Location: cart.php');
        exit;
    }
}

// Hapus satu produk dari cart
if (isset($_GET['delete'])) {
    $delete_id = $_GET['delete'];
    $delete_id = mysqli_real_escape_string($conn, $delete_id);

    mysqli_query($conn, "DELETE FROM cart WHERE id = '$delete_id'") or die('query failed');
    header('Location: cart.php');
    exit;
}

// Hapus semua produk dari cart berdasarkan session_id
if (isset($_GET['delete_all'])) {
    mysqli_query($conn, "DELETE FROM cart WHERE session_id = '$session_id'") or die('query failed');
    header('Location: cart.php');
    exit;
}

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Keranjang</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.8.1/slick.min.css"/>
    <link rel="stylesheet" href="main.css">
</head>
<body>

<?php include 'header.php' ;?> 

<div class="banner">
    <div class="detail">
        <h1>Halaman Keranjang</h1>
        <a href="index.php" class="btn-back">← Kembali ke Beranda</a>
    </div>
</div>

    <?php
    if (isset($message)) : ?>
    <div class="message">
        <?= htmlspecialchars($message) ?>
        <i class="bi bi-x" onclick="this.parentElement.style.display='none';"></i>
    </div>
    <?php endif; ?>

    <section class="shop">
        <h1>Daftar Keranjang</h1>
        <div class="produk-menu-content">
    <?php
    $grand_total = 0;
$select_cart = mysqli_query($conn, "SELECT * FROM cart WHERE session_id = '$session_id'") or die(mysqli_error($conn));
if (mysqli_num_rows($select_cart) > 0) {
    while ($fetch_cart = mysqli_fetch_assoc($select_cart)) {
        ?>

        <div class="box">  
            <div class="icon">
                <a href="cart.php?delete=<?= $fetch_cart['id']; ?>" class="bi bi-x" onclick="return confirm('Yakin Ingin Hapus?')"></a>
            </div>

            <img src="image/<?= $fetch_cart['image']; ?>" alt="<?= $fetch_cart['nama']; ?>">
            <div class="price">Rp <?= number_format($fetch_cart['harga']); ?></div>
            <div class="name"><?= $fetch_cart['nama']; ?></div>

            <form method="post">
                <input type="hidden" name="update_qty_id" value="<?= $fetch_cart['id']; ?>">
                <div class="qty">
                    <input type="number" name="update_qty" min="1" value="<?= $fetch_cart['quantity']; ?>">
                    <input type="submit" name="update_qty_btn" value="Update">
                </div>
            </form>

            <div class="total-amt">
                Total Harga : <span>Rp <?= number_format($fetch_cart['harga'] * $fetch_cart['quantity']); ?></span>
            </div>
        </div>

    <?php
            $grand_total += $fetch_cart['harga'] * $fetch_cart['quantity'];
    }
} else {
    echo '<p class="empty">Belum Ada Produk</p>';
}
?>
</div>

<div class="cart_footer">


    <div class="cart_total">
        <p>Total Harga : <span>Rp <?= number_format($grand_total); ?></span></p>
        <div class="cart_btn_group">
            <a href="index.php" class="cart-btn">Lanjutkan memilih</a>
            <a href="checkout.php" class="cart-btn <?= ($grand_total > 0) ? '' : 'disabled' ?>" <?= ($grand_total > 0) ? '' : 'onclick="return false;"' ?>>Pesan</a>
        </div>
    </div>
    <div class="dlt_center">
        <a href="cart.php?delete_all" class="btn" onclick="return confirm('Yakin Ingin Hapus Semua?')">Hapus Semua</a>
    </div>
</div>


    </section>

<!-- Slick & jQuery -->
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.8.1/slick.min.js"></script>
<script src="script2.js"></script>
</body>
</html>
