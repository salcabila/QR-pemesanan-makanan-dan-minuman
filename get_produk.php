<?php
include 'connection.php';

$filter_tipe = isset($_GET['tipe']) ? $_GET['tipe'] : '';
$filter_query = "SELECT * FROM produk";
if ($filter_tipe && in_array($filter_tipe, ['makanan', 'minuman', 'pelengkap'])) {
    $filter_query .= " WHERE tipe = '$filter_tipe'";
}

$status_data = json_decode(file_get_contents('produk_status.json'), true);
$select_produk = mysqli_query($conn, $filter_query) or die(mysqli_error($conn));

if (mysqli_num_rows($select_produk) > 0) {
    while ($fetch_produk = mysqli_fetch_assoc($select_produk)) {
        if (in_array($fetch_produk['id'], $status_data['nonaktif'])) {
            continue;
        }
?>
    <form method="post" class="card">
        <img src="image/<?= $fetch_produk['image']; ?>" alt="<?= $fetch_produk['nama']; ?>">
        <div class="price">Rp <?= number_format($fetch_produk['harga']); ?></div>
        <div class="name"><?= $fetch_produk['nama']; ?></div>

        <input type="hidden" name="product_id" value="<?= $fetch_produk['id']; ?>">
        <input type="hidden" name="product_name" value="<?= $fetch_produk['nama']; ?>">
        <input type="hidden" name="product_price" value="<?= $fetch_produk['harga']; ?>">
        <input type="hidden" name="product_quantity" value="1">
        <input type="hidden" name="product_image" value="<?= $fetch_produk['image']; ?>">

        <div class="icon">
            <a href="view_page.php?pid=<?= $fetch_produk['id']; ?>" class="bi bi-eye-fill"></a>
            <button type="submit" name="add_to_cart" class="bi bi-cart"></button>
        </div>
    </form>
<?php
    }
} else {
    echo '<p class="empty">Belum Ada Produk</p>';
}
?>
