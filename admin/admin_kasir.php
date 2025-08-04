<?php
session_start();
include '../connection.php';

if (!isset($_SESSION['user_nama'])) {
    header('Location: login.php');
    exit;
}

// Proses validasi pembayaran
if (isset($_POST['validasi_bayar']) && isset($_POST['order_id'])) {
    $order_id = intval($_POST['order_id']);
    mysqli_query($conn, "UPDATE tbl_order SET status_pembayaran='dibayar' WHERE id=$order_id") or die(mysqli_error($conn));
    header("Location: admin_kasir.php");
    exit;
}

// Ambil data pelanggan unik
$pelanggan = mysqli_query($conn, "SELECT DISTINCT nama FROM tbl_order ORDER BY nama ASC");

// Filter berdasarkan nama jika dikirim
$filter_nama = isset($_GET['nama']) ? mysqli_real_escape_string($conn, $_GET['nama']) : '';
$query = "SELECT * FROM tbl_order";
if ($filter_nama !== '') {
    $query .= " WHERE nama = '$filter_nama'";
}
$query .= " ORDER BY id DESC";
$orders = mysqli_query($conn, $query) or die(mysqli_error($conn));
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Halaman Kasir</title>
    <link rel="stylesheet" href="style.css">
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background-color: #f0f0f5;
            padding: 2rem;
        }
        .kasir-container {
            max-width: 1000px;
            margin: auto;
        }
        h2 {
            text-align: center;
            margin-bottom: 2rem;
        }
        .filter-form {
            margin-bottom: 2rem;
            text-align: center;
        }
        .order-card {
            background: #fff;
            border-radius: 10px;
            padding: 1.5rem;
            margin-bottom: 1.5rem;
            box-shadow: 0 3px 8px rgba(0, 0, 0, 0.1);
        }
        .order-card h3 {
            margin-top: 0;
        }
        .order-info {
            margin-bottom: 1rem;
        }
        .status-pending { color: red; font-weight: bold; }
        .status-dibayar { color: green; font-weight: bold; }
        .btn {
            padding: 0.5rem 1rem;
            margin-top: 0.5rem;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-size: 0.9rem;
        }
        .btn-validasi {
            background-color: #27ae60;
            color: white;
        }
        .btn-struk {
            background-color: #2c3e50;
            color: white;
            margin-left: 0.5rem;
        }
        select {
            padding: 0.4rem;
            font-size: 1rem;
        }
        .bukti-container img {
            max-width: 150px;
            max-height: 150px;
            display: block;
            margin-top: 0.5rem;
            border-radius: 8px;
        }
        .popup-gambar {
            position: fixed;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            max-width: 90%;
            max-height: 90%;
            border-radius: 10px;
            box-shadow: 0 0 20px rgba(0,0,0,0.5);
            z-index: 999;
            display: none;
            background: white;
            padding: 10px;
        }
        .popup-gambar img {
            max-width: 100%;
            max-height: 80vh;
            display: block;
            margin: auto;
        }
        .popup-close {
            position: absolute;
            top: 5px;
            right: 15px;
            font-size: 24px;
            color: red;
            font-weight: bold;
            cursor: pointer;
        }

        .btn-manual {
        background-color: #2980b9;
        color: white;
        padding: 0.6rem 1.2rem;
        border: none;
        border-radius: 6px;
        text-decoration: none;
        font-size: 1rem;
        box-shadow: 0 2px 5px rgba(0,0,0,0.15);
        transition: background 0.3s ease;
    }

    .btn-manual:hover {
        background-color: #1c5980;
    }

    </style>
</head>
<body>
<div class="kasir-container">
    <h2>Halaman Admin Kasir</h2>
    <div style="text-align:center; margin-bottom: 20px;">
    <a href="kasir_manual.php" class="btn btn-manual">➕ Tambah Pesanan Manual</a>
</div>


    <form class="filter-form" method="GET">
        <label for="nama">Filter berdasarkan nama: </label>
        <select name="nama" onchange="this.form.submit()">
            <option value="">-- Semua --</option>
            <?php while ($nama = mysqli_fetch_assoc($pelanggan)) { ?>
                <option value="<?= htmlspecialchars($nama['nama']) ?>" <?= ($filter_nama == $nama['nama']) ? 'selected' : '' ?>>
                    <?= htmlspecialchars($nama['nama']) ?>
                </option>
            <?php } ?>
        </select>
    </form>

    <?php
    if (mysqli_num_rows($orders) > 0) {
        while ($row = mysqli_fetch_assoc($orders)) {
            echo "<div class='order-card'>";
            echo "<h3>Pesanan #{$row['id']} - {$row['nama']}</h3>";
            echo "<div class='order-info'><strong>Meja:</strong> {$row['meja']}</div>";
            echo "<div class='order-info'><strong>Total Produk:</strong> {$row['total_produk']} | <strong>Total Harga:</strong> Rp " . number_format($row['total_harga'], 0, ',', '.') . "</div>";
            echo "<div class='order-info'><strong>Metode Pembayaran:</strong> {$row['metode_pembayaran']}</div>";

            // Jika metode transfer dan ada bukti
            if (strtolower($row['metode_pembayaran']) === 'non-tunai' && !empty($row['bukti_pembayaran'])) {
                echo "<div class='order-info bukti-container'><strong>Bukti Pembayaran:</strong><br>";
                $gambar = "../image/{$row['bukti_pembayaran']}";
                echo "<img src='$gambar' onclick='bukaPopup(\"$gambar\")' style='max-width:120px; cursor:pointer; border-radius:6px; box-shadow:0 1px 4px rgba(0,0,0,0.2);'>";

            }
            
            echo "<div class='order-info'><strong>Status Pembayaran:</strong> ";
            echo ($row['status_pembayaran'] === 'dibayar') ? "<span class='status-dibayar'>Sudah Dibayar</span>" : "<span class='status-pending'>Menunggu Pembayaran</span>";
            echo "</div>";

            // Tombol aksi
            if ($row['status_pembayaran'] !== 'dibayar') {
                echo "<form method='POST' style='display:inline;'>";
                echo "<input type='hidden' name='order_id' value='{$row['id']}'>";
                echo "<button type='submit' name='validasi_bayar' class='btn btn-validasi'>Tandai Sudah Dibayar</button>";
                echo "</form>";
            }
            echo "<a href='cetak_struk.php?id={$row['id']}' class='btn btn-struk' target='_blank'>Cetak Struk</a>";
            echo "</div>";
        }
    } else {
        echo "<p style='text-align:center;'>Tidak ada pesanan untuk ditampilkan.</p>";
    }
    ?>


</div>
<div class="popup-gambar" id="popupGambar">
    <span class="popup-close" onclick="tutupPopup()">&times;</span>
    <img id="gambarPopup" src="" alt="Bukti Pembayaran">
</div>
<script>
function bukaPopup(src) {
    document.getElementById("gambarPopup").src = src;
    document.getElementById("popupGambar").style.display = "block";
}

function tutupPopup() {
    document.getElementById("popupGambar").style.display = "none";
}
</script>
</body>
</html>
