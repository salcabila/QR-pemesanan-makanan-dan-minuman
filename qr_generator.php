<?php

//library
include "phpqrcode/qrlib.php";

// URL yang ingin dimasukkan ke QR
$url = " https://a7d7-101-128-104-186.ngrok-free.app/P_Unggang_App/index.php"; 

// folder
$folder = "qrcodes/";
if (!file_exists($folder)) {
    mkdir($folder);
}

// Nama file output QR
$filename = $folder . "qr_pondokunggang.png";

// Generate QR dan simpan sebagai file
QRcode::png($url, $filename, QR_ECLEVEL_H, 10);

// Menampilkan hasil QR di halaman
echo "<h3>Scan QR Code untuk buka aplikasi pemesanan:</h3>";
echo "<img src='$filename' style='width:300px'>";
