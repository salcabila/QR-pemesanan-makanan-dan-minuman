<?php
session_start();
if (!isset($_SESSION['user_nama']) || $_SESSION['user_role'] !== 'manajer') {
    header('Location: ../login.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Panel Manajer</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>

<?php include 'manajer_header.php'; ?>

<form method="post" action="export_excel.php" style="display:inline;">
    <input type="hidden" name="jenis" value="<?= isset($_POST['jenis']) ? $_POST['jenis'] : '' ?>">
    <input type="hidden" name="tanggal" value="<?= isset($_POST['tanggal']) ? $_POST['tanggal'] : '' ?>">
    <button type="submit" name="export_excel" class="btn-export">
        <i class="bi bi-file-earmark-excel"></i> Export ke Excel
    </button>
</form>

<form method="post" action="export_word.php" style="display:inline;">
    <input type="hidden" name="jenis" value="<?= isset($_POST['jenis']) ? $_POST['jenis'] : '' ?>">
    <input type="hidden" name="tanggal" value="<?= isset($_POST['tanggal']) ? $_POST['tanggal'] : '' ?>">
    <button type="submit" name="export_word" class="btn-export">
        <i class="bi bi-file-earmark-word"></i> Export ke Word
    </button>
</form>




<?php include 'manajer_laporan.php'; ?>

<script src="../script.js"></script>
</body>
</html>
