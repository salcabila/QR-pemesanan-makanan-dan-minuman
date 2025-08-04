<?php
session_start();
include 'connection.php';

// Tampilkan pesan jika ada, lalu hapus dari session
if (isset($_SESSION['message'])) {
    $message = $_SESSION['message'];
    unset($_SESSION['message']);
}

// Tombol tambah ke keranjang
if (isset($_POST['add_to_cart'])) {
    $product_id      = $_POST['product_id'];
    $product_name    = $_POST['product_name'];
    $product_quantity = $_POST['product_quantity'];
    $product_price   = $_POST['product_price'];
    $product_image   = $_POST['product_image'];
    $session_id      = session_id();

    // Cek apakah produk sudah ada di keranjang
    $check_cart = mysqli_query($conn, "SELECT * FROM cart WHERE nama = '$product_name' AND session_id = '$session_id'")
        or die(mysqli_error($conn));

    if (mysqli_num_rows($check_cart) > 0) {
        $_SESSION['message'] = 'Produk sudah ada di keranjang';
    } else {
        mysqli_query($conn, "INSERT INTO cart (session_id, pid, nama, quantity, harga, image)
            VALUES ('$session_id', '$product_id', '$product_name', '$product_quantity', '$product_price', '$product_image')")
            or die(mysqli_error($conn));
        $_SESSION['message'] = 'Produk berhasil ditambahkan ke keranjang';
    }

    // Redirect agar tidak submit ulang dan scroll ke #produk-menu
    header("Location: " . $_SERVER['PHP_SELF'] . "?pid=$product_id#produk-menu");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Produk</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.8.1/slick.min.css"/>
    <link rel="stylesheet" href="main.css">
</head>
<body>
<?php include 'header.php' ;?> 

<?php if (isset($message)) : ?>
<div class="message">
    <?= htmlspecialchars($message) ?>
    <i class="bi bi-x" onclick="this.parentElement.style.display='none';"></i>
</div>
<?php endif; ?>

<section class="view_page" id="produk-menu">
    <?php
    if (isset($_GET['pid'])) {
        $pid = mysqli_real_escape_string($conn, $_GET['pid']);
        $select_produk = mysqli_query($conn, "SELECT * FROM produk WHERE id='$pid'") or die('Query gagal');
        if (mysqli_num_rows($select_produk)) {
            $fetch_produk = mysqli_fetch_assoc($select_produk);
            ?>
            
            <form method="post">
        <div class="left-side">
            <img src="image/<?= htmlspecialchars($fetch_produk['image']) ?>" alt="<?= htmlspecialchars($fetch_produk['nama']) ?>">

            <div class="quantity-wrap" style="margin-top: 1.5rem;">
            <input type="number" name="product_quantity" value="1" min="1" class="quantity">
            </div>

            <button type="submit" name="add_to_cart" class="bi bi-cart" style="margin-top: 1rem;">
            Tambah ke Keranjang
            </button>
        </div>

        <div class="right-side">
            <div class="name"><?= htmlspecialchars($fetch_produk['nama']) ?></div>
            <div class="price">Rp <?= number_format($fetch_produk['harga']) ?></div>
            <div class="detail"><?= htmlspecialchars($fetch_produk['detail_produk']) ?></div>
            

            <!-- Hidden Inputs -->
            <input type="hidden" name="product_id" value="<?= $fetch_produk['id'] ?>">
            <input type="hidden" name="product_name" value="<?= htmlspecialchars($fetch_produk['nama']) ?>">
            <input type="hidden" name="detail_produk" value="<?= htmlspecialchars($fetch_produk['detail_produk']) ?>">
            <input type="hidden" name="product_price" value="<?= $fetch_produk['harga'] ?>">
            <input type="hidden" name="product_image" value="<?= htmlspecialchars($fetch_produk['image']) ?>">
        </div>
        </form>

        <?php
        } else {
            echo "<p>Produk tidak ditemukan.</p>";
        }
    } else {
        echo "<p>ID produk tidak valid.</p>";
    }
?>
</section>

<!-- Slick & jQuery -->
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.8.1/slick.min.js"></script>
<script src="script2.js"></script>
</body>
</html>
