<?php
include 'connection.php';
session_start();

$session_id = session_id();

// Tambah ke keranjang jika diklik
if (isset($_POST['add_to_cart'])) {
    $product_id = $_POST['product_id'];
    $product_name = $_POST['product_name'];
    $product_quantity = $_POST['product_quantity'];
    $product_price = $_POST['product_price'];
    $product_image = $_POST['product_image'];

    $cart_num = mysqli_query($conn, "SELECT * FROM cart WHERE nama = '$product_name' AND session_id = '$session_id'") or die(mysqli_error($conn));

    if (mysqli_num_rows($cart_num) > 0) {
        $message[] = 'Produk sudah ada di keranjang';
    } else {
        mysqli_query($conn, "INSERT INTO cart (session_id, pid, nama, quantity, harga, image) 
            VALUES ('$session_id', '$product_id', '$product_name', '$product_quantity', '$product_price', '$product_image')") 
            or die(mysqli_error($conn));
        $message[] = 'Produk berhasil ditambahkan ke keranjang';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Beranda - Restoran</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.8.1/slick.min.css"/>
    <link rel="stylesheet" href="main.css">
</head>
<body>
<?php include 'header.php' ;?> 

<!-- ----------Home Slider------------- -->
<div class="container-fluid">
    <div class="hero-slider">
        <div class="slider-item">
            <img src="img/Slide1.png" alt="Slide 1">
            <div class="slider-caption">
                <h1>Selamat Datang Di<br>Pondok Unggang Palembang</h1>
                <p>Kami menyediakan berbagai macam makanan dan minuman yang menggugah selera dengan kualitas terbaik.</p>
                <a href="#produk-menu" class="sliderbtn">Pesan Sekarang</a>
            </div>
        </div>
        <div class="slider-item">
            <img src="img/Slide2.png" alt="Slide 2">
            <div class="slider-caption">
                <h1>Rasakan Lezatnya Setiap Suapan</h1>
                <p>Sajian khas yang menggugah selera, dihidangkan hangat dengan pelayanan ramah dan cepat.</p>
                <a href="#produk-menu" class="sliderbtn">Pesan Sekarang</a>
            </div>
        </div>
    </div>

    <div class="controls">
        <i class="bi bi-chevron-left prev"></i>
        <i class="bi bi-chevron-right next"></i>
    </div>
</div>

<div class="line3"></div>

<?php include 'homeshop.php'; ?>
<?php include 'footer.php'; ?>

<!-- Sidebar Cart Container -->
<div id="cartSidebar" class="cart-sidebar"></div>

<!-- Overlay -->
<div id="cartOverlay" class="cart-overlay"></div>


<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.8.1/slick.min.js"></script>
<script src="script2.js"></script>
<script>
  $(document).ready(function () {
    $('.btn-filter').click(function (e) {
      e.preventDefault();
      var tipe = $(this).data('tipe');

      $('.btn-filter').removeClass('active');
      $(this).addClass('active');

      $('#produkList').load('get_produk.php?tipe=' + tipe);
    });
  });
</script>

</body>
</html>
