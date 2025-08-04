<?php
include 'connection.php';


// Tampilkan pesan jika ada
if (isset($_SESSION['message'])) {
    $message = $_SESSION['message'];
    unset($_SESSION['message']);
}

// Proses tambah ke keranjang
if (isset($_POST['add_to_cart'])) {
    $product_id      = $_POST['product_id'];
    $product_name    = $_POST['product_name'];
    $product_quantity = $_POST['product_quantity'];
    $product_price   = $_POST['product_price'];
    $product_image   = $_POST['product_image'];
    $session_id      = session_id();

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

    header("Location: " . $_SERVER['PHP_SELF'] . "#produk-menu");
    exit;
}
?>

<!-- Bagian Menu -->
<section class="produk-menu" id="produk-menu">
  <h2>Menu di Pondok Unggang</h2>

  <!-- Tampilkan pesan -->
  <?php if (isset($message)) : ?>
    <div class="message">
      <?= $message ?>
      <i class="bi bi-x" onclick="this.parentElement.style.display='none';"></i>
    </div>
  <?php endif; ?>

  <!-- Tombol Filter -->
  <div class="filter-buttons">
    <a href="#" class="btn-filter active" data-tipe="">Semua</a>
    <a href="#" class="btn-filter" data-tipe="makanan">Makanan</a>
    <a href="#" class="btn-filter" data-tipe="minuman">Minuman</a>
    <a href="#" class="btn-filter" data-tipe="pelengkap">Pelengkap</a>
  </div>

  <!-- Tempat produk akan dimuat -->
  <div class="produk-menu-content" id="produkList">
    <?php include 'get_produk.php'; ?>
  </div>
</section>

<!-- Script AJAX untuk Filter -->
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
