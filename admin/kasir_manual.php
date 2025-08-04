<?php
session_start();
include '../connection.php';

if (!isset($_SESSION['user_nama'])) {
    header('Location: login.php');
    exit;
}

// Ambil keyword pencarian jika ada
$keyword = isset($_GET['keyword']) ? mysqli_real_escape_string($conn, $_GET['keyword']) : '';
$query_produk = "SELECT * FROM produk";
if ($keyword !== '') {
    $query_produk .= " WHERE nama LIKE '%$keyword%'";
}
$query_produk .= " ORDER BY nama ASC";
$produk_result = mysqli_query($conn, $query_produk) or die(mysqli_error($conn));

// Proses simpan pesanan
if (isset($_POST['submit_pesanan'])) {
    $nama = mysqli_real_escape_string($conn, $_POST['nama']);
    $meja = mysqli_real_escape_string($conn, $_POST['meja']);
    $metode = mysqli_real_escape_string($conn, $_POST['metode']);
    $status_pembayaran = ($metode == 'tunai') ? 'dibayar' : 'menunggu';
    $tanggal = date('Y-m-d H:i:s');

    $produk_ids = $_POST['produk']; // array id produk
    $jumlah = $_POST['jumlah'];     // array jumlah produk

    $total_produk = 0;
    $total_harga = 0;

    foreach ($produk_ids as $key => $id_produk) {
        $qty = intval($jumlah[$key]);
        if ($qty <= 0) {
            continue;
        }

        $query_produk = mysqli_query($conn, "SELECT * FROM produk WHERE id=$id_produk LIMIT 1");
        $data_produk = mysqli_fetch_assoc($query_produk);

        $harga = $data_produk['harga'] * $qty;
        $total_harga += $harga;
        $total_produk += $qty;
    }

    // Simpan ke tbl_order
    mysqli_query($conn, "INSERT INTO tbl_order (nama, meja, total_produk, total_harga, metode_pembayaran, status_pembayaran, status_pesanan, tanggal_transaksi)
        VALUES ('$nama', '$meja', '$total_produk', '$total_harga', '$metode', '$status_pembayaran', 'sedang_dibuat', '$tanggal')") or die(mysqli_error($conn));

    $last_id = mysqli_insert_id($conn); // ambil ID order terakhir

    // Simpan ke order_detail
    foreach ($produk_ids as $key => $id_produk) {
        $qty = intval($jumlah[$key]);
        if ($qty <= 0) {
            continue;
        }

        $query_produk = mysqli_query($conn, "SELECT nama FROM produk WHERE id=$id_produk");
        $produk_data = mysqli_fetch_assoc($query_produk);
        $nama_produk = mysqli_real_escape_string($conn, $produk_data['nama']);

        mysqli_query($conn, "INSERT INTO order_detail (order_id, produk_id, nama_produk, quantity)
            VALUES ('$last_id', '$id_produk', '$nama_produk', '$qty')") or die(mysqli_error($conn));
    }

    header("Location: cetak_struk.php?id=$last_id");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kasir Manual</title>
    <link rel="stylesheet" href="style.css">
    <style>
        body { font-family: Arial; padding: 2rem; background-color: #f9f9f9; }
        .container { max-width: 900px; margin: auto; background: #fff; padding: 2rem; border-radius: 10px; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
        h2 { text-align: center; margin-bottom: 1rem; }
        label { display: block; margin-top: 1rem; }
        input, select { width: 100%; padding: 0.6rem; margin-top: 0.3rem; }
        table { width: 100%; margin-top: 1rem; border-collapse: collapse; }
        th, td { padding: 0.6rem; border-bottom: 1px solid #ccc; text-align: center; }
        .btn-submit { margin-top: 1.5rem; background-color: #2ecc71; color: white; padding: 0.8rem 1.5rem; border: none; cursor: pointer; border-radius: 5px; }
    </style>
</head>
<body>
<div class="container">
    <h2>Input Pesanan Kasir (Manual)</h2>

    <form method="GET" style="margin-bottom: 20px;">
        <input type="text" name="keyword" placeholder="Cari produk..." value="<?= htmlspecialchars($keyword) ?>" style="padding: 6px 10px; font-size: 16px;">
        <button type="submit" style="padding: 6px 12px; font-size: 16px; background: #3498db; color: #fff; border: none; border-radius: 4px;">Cari</button>
    </form>

    <form method="post">
        <label>Nama Pelanggan</label>
        <input type="text" name="nama" required>

        <label>No Meja</label>
        <input type="text" name="meja" required>

        <label>Metode Pembayaran</label>
        <select name="metode" required>
            <option value="tunai">Tunai</option>
            <option value="transfer">Transfer</option>
        </select>

        <table>
            <thead>
                <tr>
                    <th>Produk</th>
                    <th>Harga</th>
                    <th>Qty</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = mysqli_fetch_assoc($produk_result)) { ?>
                    <tr>
                        <td>
                            <input type="hidden" name="produk[]" value="<?= $row['id'] ?>">
                            <?= htmlspecialchars($row['nama']) ?>
                        </td>
                        <td>Rp <?= number_format($row['harga'], 0, ',', '.') ?></td>
                        <td><input type="number" name="jumlah[]" min="0" value="0" style="width:60px;"></td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>

        <button type="submit" name="submit_pesanan" class="btn-submit">Simpan & Cetak Struk</button>
    </form>
</div>
</body>
</html>
