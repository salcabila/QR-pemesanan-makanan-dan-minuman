<?php
session_start();
$session_id = session_id();
date_default_timezone_set('Asia/Jakarta');
include 'connection.php';

if (isset($_SESSION['message'])) {
    $message = $_SESSION['message'];
    unset($_SESSION['message']);
}

if (isset($_POST['order-btn'])) {
    $nama = mysqli_real_escape_string($conn, $_POST['nama']);
    $meja = mysqli_real_escape_string($conn, $_POST['meja']);
    $method = mysqli_real_escape_string($conn, $_POST['method']);
    $tanggal_transaksi = date('Y-m-d H:i:s');
    $cart_total = 0;
    $jumlah_produk = 0;
    $addon_total = 0;
    $addon_nama = [];

    if (!empty($_POST['addon'])) {
        foreach ($_POST['addon'] as $addon_data) {
            list($addon_id, $addon_harga, $addon_nama_item) = explode(':', $addon_data);
            $addon_total += (int)$addon_harga;
            $addon_nama[] = $addon_nama_item;
        }
    }

    $bukti_pembayaran = '';
    if (!empty($_FILES['bukti']['name'])) {
        $file_name = $_FILES['bukti']['name'];
        $file_tmp = $_FILES['bukti']['tmp_name'];
        $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
        $allowed = ['jpg', 'jpeg', 'png'];

        if (in_array($file_ext, $allowed)) {
            $bukti_pembayaran = uniqid() . '.' . $file_ext;
            move_uploaded_file($file_tmp, 'image/' . $bukti_pembayaran);
        }
    }

    $cart_query = mysqli_query($conn, "SELECT * FROM cart WHERE session_id='$session_id'") or die('query failed');
    if (mysqli_num_rows($cart_query) > 0) {
        while ($cart_item = mysqli_fetch_assoc($cart_query)) {
            $sub_total = $cart_item['harga'] * $cart_item['quantity'];
            $cart_total += $sub_total;
            $cart_total += $addon_total;
            $jumlah_produk += $cart_item['quantity'];
        }
    }

    $total_produk = $jumlah_produk;
    $status_pesanan = 'menunggu_konfirmasi';

    mysqli_query($conn, "INSERT INTO tbl_order (session_id, nama, meja, total_produk, total_harga, metode_pembayaran, bukti_pembayaran, status_pesanan, tanggal_transaksi) VALUES ('$session_id', '$nama', '$meja', '$total_produk', '$cart_total', '$method', '$bukti_pembayaran', '$status_pesanan', '$tanggal_transaksi')") or die(mysqli_error($conn));

    $order_id = mysqli_insert_id($conn);
    $cart_query = mysqli_query($conn, "SELECT * FROM cart WHERE session_id='$session_id'") or die('query failed');
    while ($cart_item = mysqli_fetch_assoc($cart_query)) {
        $produk_id = (int)$cart_item['pid'];
        $nama_produk = mysqli_real_escape_string($conn, $cart_item['nama']);
        $qty = (int)$cart_item['quantity'];

        mysqli_query($conn, "INSERT INTO order_detail (order_id, produk_id, nama_produk, quantity) 
        VALUES ('$order_id', '$produk_id', '$nama_produk', '$qty')") or die(mysqli_error($conn));
    }

    if (!empty($_POST['addon'])) {
        foreach ($_POST['addon'] as $addon_data) {
            list($addon_id, $addon_harga, $addon_nama_item) = explode(':', $addon_data);
            mysqli_query($conn, "INSERT INTO order_detail (order_id, produk_id, nama_produk, quantity)
                VALUES ('$order_id', '$addon_id', '$addon_nama_item', 1)") or die(mysqli_error($conn));
        }
    }

    mysqli_query($conn, "DELETE FROM cart WHERE session_id='$session_id'");
    $_SESSION['message'][] = 'Pesanan telah berhasil dikirim';
    header('location:checkout.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.8.1/slick.min.css"/>
    <link rel="stylesheet" href="main.css">
</head>
<body>

<?php include 'header.php'; ?>

<div class="banner">
    <div class="detail">
        <h1>Halaman CheckOut</h1>
        <a href="index.php" class="btn-back">← Kembali ke Beranda</a>
    </div>
</div>

<div class="line"></div>
<div class="checkout-form">
   <h1 class="title">Form Pemesanan</h1>

   <?php if (isset($message)) {
       foreach ($message as $msg) {
           echo '
            <div class="message">
                <span>' . $msg . '</span>
                <i class="bi bi-x-circle" onclick="this.parentElement.remove()"></i>
            </div>';
       }
   } ?>

<form method="post" enctype="multipart/form-data">
<div class="display-order">
    <div class="box-container">
        <?php
        $select_cart = mysqli_query($conn, "SELECT * FROM cart WHERE session_id='$session_id'") or die('query failed');
        $grand_total = 0;
        if (mysqli_num_rows($select_cart) > 0) {
            while ($fetch_cart = mysqli_fetch_assoc($select_cart)) {
                $total_harga = $fetch_cart['harga'] * $fetch_cart['quantity'];
                $grand_total += $total_harga;
        ?>
        <div class="box">
            <img src="image/<?php echo $fetch_cart['image']; ?>" alt="<?= $fetch_cart['nama']; ?>" class="checkout-product-img">
            <span><?= $fetch_cart['nama']; ?> (<?= $fetch_cart['quantity']; ?>)</span>
        </div>
        <?php }
        } ?>
    </div>

    <div class="grand-total">
        Total: Rp <?= number_format($grand_total, 2, ',', '.'); ?>
    </div>
    
    <!-- add on -->
    <?php
    $addon_query = mysqli_query($conn, "SELECT * FROM produk WHERE tipe='addon'") or die('query gagal');
    if (mysqli_num_rows($addon_query) > 0) {
        echo '
        <div style="text-align:center; margin-top:20px;">
            <label style="font-weight:bold; display:block; margin-bottom: 10px;">Tambahan</label>
            <div class="addon-container">';
        while ($addon = mysqli_fetch_assoc($addon_query)) {
            $addon_id = $addon['id'];
            $addon_harga = $addon['harga'];
            $addon_nama = $addon['nama'];

            echo '<label class="addon-item">
                <input type="checkbox" class="addon-checkbox" data-harga="' . $addon_harga . '" name="addon[]" value="' . $addon_id . ':' . $addon_harga . ':' . $addon_nama . '">
                ' . $addon_nama . '<br>(+Rp' . number_format($addon_harga, 0, ',', '.') . ')
            </label>';
        }
        echo '</div></div>';
    }
    ?>

</div>

    <div class="input-field">
        <label>Nama</label>
        <input type="text" name="nama" placeholder="Masukkan Nama Anda" required>
    </div>
    <div class="input-field">
        <label>Nomor Meja</label>
        <input type="number" name="meja" placeholder="Masukkan Nomor Meja Anda" required>
    </div>
    <div class="input-field">
        <label>Pilih Metode Pembayaran</label>
        <select name="method" required>
            <option selected disabled>Pilih Metode Pembayaran</option>
            <option value="Tunai">Tunai</option>
            <option value="non-tunai">Non-Tunai</option>
        </select>
    </div>

    <div id="tunai-info" class="payment-info tunai" style="display:none;">
        Silakan lakukan pembayaran langsung ke kasir.
    </div>

    <div id="non-tunai-info" class="payment-info non-tunai" style="display:none;">
        Silakan transfer ke rekening berikut:<br>
        <strong>BANK BNI - 1234567890 a.n. Pondok Unggang</strong><br>
        Atau scan QRIS di bawah ini:<br>
        <img src="image/contoh_qr.jpg" alt="QRIS" class="qr-code" id="qrImage" style="cursor:pointer; max-width:150px; border-radius:8px;">
    </div>

    <div class="input-field" id="upload-field" style="display:none;">
        <label>Upload Bukti Pembayaran (jpg/png/jpeg)</label>
        <input type="file" name="bukti" accept=".jpg, .jpeg, .png">
    </div>

    <input type="submit" name="order-btn" class="btn" value="Pesan">
</form>
</div>

<!-- Modal popup QR -->
<div id="qrModal" style="display:none; position:fixed; z-index:9999; padding-top:50px; left:0; top:0; width:100%; height:100%; overflow:auto; background-color:rgba(0,0,0,0.8);">
  <span onclick="document.getElementById('qrModal').style.display='none'" 
        style="position:absolute; top:30px; right:40px; color:white; font-size:40px; font-weight:bold; cursor:pointer;">&times;</span>
  <img id="qrPreview" style="display:block; margin:auto; max-width:80%; max-height:80%; border-radius:10px;">
</div>

<script>
const checkboxes = document.querySelectorAll('.addon-checkbox');
const totalElement = document.querySelector('.grand-total');
let baseTotal = <?= $grand_total; ?>;

function updateTotal() {
  let addonTotal = 0;
  checkboxes.forEach(cb => {
    if (cb.checked) {
      addonTotal += parseInt(cb.dataset.harga);
    }
  });

  const finalTotal = baseTotal + addonTotal;
  totalElement.innerHTML = 'Total: Rp ' + finalTotal.toLocaleString('id-ID', {minimumFractionDigits: 2});
}

checkboxes.forEach(cb => {
  cb.addEventListener('change', updateTotal);
});
</script>


<script>
document.querySelector('select[name="method"]').addEventListener('change', function () {
  const tunaiInfo = document.getElementById('tunai-info');
  const nonTunaiInfo = document.getElementById('non-tunai-info');
  const uploadField = document.getElementById('upload-field');

  if (this.value === 'Tunai') {
    tunaiInfo.style.display = 'block';
    nonTunaiInfo.style.display = 'none';
    uploadField.style.display = 'none';
  } else if (this.value === 'non-tunai') {
    tunaiInfo.style.display = 'none';
    nonTunaiInfo.style.display = 'block';
    uploadField.style.display = 'block';
  } else {
    tunaiInfo.style.display = 'none';
    nonTunaiInfo.style.display = 'none';
    uploadField.style.display = 'none';
  }
});

// Validasi bukti bayar saat non-tunai
document.querySelector('form').addEventListener('submit', function(e) {
  const metode = document.querySelector('select[name="method"]').value;
  const bukti = document.querySelector('input[name="bukti"]');

  if (metode === "non-tunai" && bukti.files.length === 0) {
    e.preventDefault();
    alert("Mohon upload bukti pembayaran untuk metode non-tunai.");
    bukti.focus();
  }
});

// Modal QR
const qrImage = document.getElementById("qrImage");
const qrModal = document.getElementById("qrModal");
const qrPreview = document.getElementById("qrPreview");

qrImage.onclick = function() {
  qrPreview.src = this.src;
  qrModal.style.display = "block";
}
</script>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.8.1/slick.min.js"></script>
<script src="script2.js"></script>
</body>
</html>
