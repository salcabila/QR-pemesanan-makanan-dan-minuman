<?php
if (!isset($_SESSION)) {
    session_start();
}

if (!isset($_SESSION['user_nama']) || $_SESSION['user_role'] !== 'manajer') {
    header("Location: ../login.php");
    exit;
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- box icon link -->
    <link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="../style.css">
    <title>Manajer Panel</title>
</head>
<body>
    <header class="header">

        <div class="flex">
            <a href="manajer_panel.php" class="logo">
                <img src="../img/logo.png" style="height: 100px; width: auto;">
            </a>
            <nav class="navbar">
            <a href="manajer_panel.php">Dashboard</a>
            <a href="manajer_ringkasan.php">Statistik Penjualan</a>
            </nav>
            <div class="icons">
                <i class="bi bi-person" id="user-btn"></i>
                <i class="bi bi-list" id="menu-btn"></i>
            </div>
            <div class="user-box">
                <p>Nama : <span><?php echo $_SESSION['user_nama']; ?></span></p>
                <form method="post">
                <a href="../admin/login.php" class="btn">Logout</a>
                </form>
            </div>
        </div>
    </header>

    <div class="banner">
    </div>

    <div class="line"></div>
    <script src="../script.js"></script>
</body>
</html>
