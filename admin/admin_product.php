<?php
session_start();

$status_file = '../produk_status.json';
if (!file_exists($status_file)) {
    file_put_contents($status_file, json_encode(["nonaktif" => []], JSON_PRETTY_PRINT));
}
$status_data = json_decode(file_get_contents($status_file), true);

// Proses tombol toggle status
if (isset($_POST['toggle_status'])) {
    $product_id = $_POST['product_id'];

    if (in_array($product_id, $status_data['nonaktif'])) {
        $status_data['nonaktif'] = array_values(array_diff($status_data['nonaktif'], [$product_id]));
    } else {
        $status_data['nonaktif'][] = $product_id;
    }

    file_put_contents($status_file, json_encode($status_data, JSON_PRETTY_PRINT));
    header("Location: admin_product.php");
    exit;
}

if (!isset($_SESSION['user_nama'])) {
    header('Location: login.php');
    exit;
}
if (isset($_POST['logout'])) {
    session_destroy();
    header('location: login.php');
}
include '../connection.php';

// Tambah produk
if (isset($_POST['add_product'])) {
    $product_name = mysqli_real_escape_string($conn, $_POST['name']);
    $product_price = mysqli_real_escape_string($conn, $_POST['price']);
    $product_detail = mysqli_real_escape_string($conn, $_POST['detail']);
    $product_type = mysqli_real_escape_string($conn, $_POST['type']);
    echo "type: " . $product_type . "<br>";
    $image = $_FILES['image']['name'];
    $image_tmp_name = $_FILES['image']['tmp_name'];
    $image_size = $_FILES['image']['size'];
    $image_folder = '../image/' . $image;

    $check = mysqli_query($conn, "SELECT nama FROM produk WHERE nama = '$product_name'") or die('query failed');
    if (mysqli_num_rows($check) > 0) {
        $message[] = 'Nama Produk Sudah Ada';
    } elseif ($image_size > 2000000) {
        $message[] = 'Ukuran Gambar Terlalu Besar';
    } else {
        $insert = mysqli_query($conn, "INSERT INTO produk (nama, harga, detail_produk, tipe, image) 
            VALUES ('$product_name', '$product_price', '$product_detail', '$product_type', '$image')") or die('query gagal');

        if ($insert) {
            move_uploaded_file($image_tmp_name, $image_folder);
            $message[] = 'Produk Berhasil Ditambahkan';
        }
    }
}

// Hapus produk
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $get_image = mysqli_query($conn, "SELECT image FROM produk WHERE id = '$id'");
    $img = mysqli_fetch_assoc($get_image);
    unlink('../image/' . $img['image']);

    mysqli_query($conn, "DELETE FROM produk WHERE id = '$id'") or die('query gagal');
    mysqli_query($conn, "DELETE FROM cart WHERE pid = '$id'") or die('query gagal');
    header('location:admin_product.php');
}

// Update produk
if (isset($_POST['update_produk'])) {
    $id = $_POST['update_id'];
    $nama = $_POST['update_nama'];
    $harga = $_POST['update_harga'];
    $detail = $_POST['update_detail'];
    $tipe = $_POST['update_type'];
    $img = $_FILES['update_image']['name'];
    $img_tmp = $_FILES['update_image']['tmp_name'];
    $img_folder = '../image/' . $img;

    if (!empty($img)) {
        mysqli_query($conn, "UPDATE produk SET 
            nama='$nama', harga='$harga', detail_produk='$detail', tipe='$tipe', image='$img' WHERE id='$id'") or die('query gagal');
        move_uploaded_file($img_tmp, $img_folder);
    } else {
        mysqli_query($conn, "UPDATE produk SET 
            nama='$nama', harga='$harga', detail_produk='$detail', tipe='$tipe' WHERE id='$id'") or die('query gagal');
    }

    header('location:admin_product.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <t<link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../style.css">

</head>
<body>

<?php include 'admin_header.php'; ?>

<?php
if (isset($message)) {
    foreach ($message as $msg) {
        echo '<div class="message"><span>' . $msg . '</span>
        <i class="bi bi-x-circle" onclick="this.parentElement.remove()"></i></div>';
    }
}
?>

<div class="line4"></div>

<section class="add-products">
    <form method="POST" enctype="multipart/form-data">
        <h1 class="title">Tambah Produk</h1>
        <div class="input-field">
            <label>Nama Produk</label>
            <input type="text" name="name" required>
        </div>
        <div class="input-field">
            <label>Harga Produk</label>
            <input type="text" name="price" required>
        </div>
        <div class="input-field">
            <label>Detail Produk</label>
            <input type="text" name="detail" required>
        </div>
        <div class="input-field">
            <label>Tipe Produk</label>
            <select name="type" required>
                <option value="">-- Pilih Tipe --</option>
                <option value="makanan">Makanan</option>
                <option value="minuman">Minuman</option>
                <option value="pelengkap">Pelengkap</option>
            </select>
        </div>
        <div class="input-field">
            <label>Foto Produk</label>
            <input type="file" name="image" accept="image/*" required>
        </div>
        <input type="submit" name="add_product" value="Tambah Produk" class="btn">
    </form>
</section>

<div class="line"></div>

<h1 class="title" style="margin-bottom: 80px;">Daftar Produk</h1>

<div class="show-products">
<form method="GET" class="search-form">
  <div class="search-box">
    <input type="text" name="search" placeholder="Cari nama produk...">
    <button type="submit"><i class="bx bx-search"></i></button>
  </div>
</form>


    <div class="show-container">

        <?php
        $search = isset($_GET['search']) ? mysqli_real_escape_string($conn, $_GET['search']) : '';
        $produk_query = "SELECT * FROM produk WHERE tipe != 'addon'";
        if (!empty($search)) {
            $produk_query .= " AND nama LIKE '%$search%'";
        }
                $produk = mysqli_query($conn, $produk_query) or die('query gagal');
        
if (mysqli_num_rows($produk) > 0) {
    while ($row = mysqli_fetch_assoc($produk)) {
        ?>
        <div class="box <?= $row['tipe'] == 'pelengkap' ? 'pelengkap' : '' ?>">

            <img src="../image/<?= $row['image']; ?>">
            <p>Harga : Rp <?= number_format($row['harga'], 0, ',', '.'); ?></p>
            <h4><?= $row['nama']; ?></h4>
            <small><i><?= ucfirst($row['tipe']); ?></i></small>
            <details><?= $row['detail_produk']; ?></details>
            <a href="admin_product.php?edit=<?= $row['id']; ?>" class="edit">Edit</a>
            <a href="admin_product.php?delete=<?= $row['id']; ?>" class="delete" onclick="return confirm('Yakin hapus produk?')">Hapus</a>

            <form method="post" style="margin-top: 5px;">
            <input type="hidden" name="product_id" value="<?= $row['id']; ?>">
            <button type="submit" name="toggle_status" 
                class="btn <?= in_array($row['id'], $status_data['nonaktif']) ? 'btn-success' : 'btn-danger' ?>" 
                style="padding: 5px 10px; font-size: 0.8rem;">
                <?= in_array($row['id'], $status_data['nonaktif']) ? 'Aktifkan' : 'Nonaktifkan' ?>
            </button>
</form>

        </div>
        <?php
    }
} else {
    echo '<div class="empty"><p>Belum Ada Produk</p></div>';
}
?>
    </div>
</div>

<section class="update-container">
<?php
if (isset($_GET['edit'])) {
    $edit_id = $_GET['edit'];
    $edit = mysqli_query($conn, "SELECT * FROM produk WHERE id = '$edit_id'") or die('query gagal');
    if (mysqli_num_rows($edit) > 0) {
        while ($edit_row = mysqli_fetch_assoc($edit)) {
            ?>
<form method="POST" enctype="multipart/form-data">
    <img src="../image/<?= $edit_row['image']; ?>">
    <input type="hidden" name="update_id" value="<?= $edit_row['id']; ?>">
    <input type="text" name="update_nama" value="<?= $edit_row['nama']; ?>">
    <input type="number" name="update_harga" value="<?= $edit_row['harga']; ?>">
    <input type="text" name="update_detail" value="<?= $edit_row['detail_produk']; ?>">
    <select name="update_type" required>
        <option value="">-- Pilih Tipe --</option>
        <option value="makanan" <?= $edit_row['tipe'] == 'makanan' ? 'selected' : '' ?>>Makanan</option>
        <option value="minuman" <?= $edit_row['tipe'] == 'minuman' ? 'selected' : '' ?>>Minuman</option>
        <option value="pelengkap" <?= $edit_row['tipe'] == 'pelengkap' ? 'selected' : '' ?>>Pelengkap</option>
    </select>
    <input type="file" name="update_image" accept="image/*">
    <input type="submit" name="update_produk" value="Update" class="edit">
    <button type="button" class="option-btn btn" onclick="window.location.href='admin_product.php'">Batal</button>
</form>
<?php
        }
        echo "<script>document.querySelector('.update-container').style.display='block'</script>";
    }
}
?>
</section>

<script src="../script.js"></script>
</body>
</html>
