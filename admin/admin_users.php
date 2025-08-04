<?php
session_start();
if (!isset($_SESSION['user_nama'])) {
    header('Location: login.php');
    exit;
}
if (isset($_POST['logout'])) {
    session_destroy();
    header('location: login.php');
}
include '../connection.php';

// Tambah user baru
if (isset($_POST['tambah_user'])) {
    $nama = mysqli_real_escape_string($conn, $_POST['nama']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);
    $role = $_POST['role'];

    // Validasi sederhana
    if (!empty($nama) && !empty($password) && !empty($role)) {
        $hashed_password = password_hash($password, PASSWORD_DEFAULT); // bisa diganti md5 jika tidak pakai bcrypt
        $insert = mysqli_query($conn, "INSERT INTO users (nama, password, role) VALUES ('$nama', '$password', '$role')") or die('Query gagal');
        $_SESSION['message_success'] = 'User baru berhasil ditambahkan';
    } else {
        $_SESSION['message_error'] = 'Semua field wajib diisi';
    }

    header("Location: admin_users.php");
    exit;
}

// Hapus user
if (isset($_GET['delete'])) {
    $delete_id = $_GET['delete'];
    mysqli_query($conn, "DELETE FROM users WHERE id = $delete_id") or die('Query gagal');
    $_SESSION['message_success'] = 'Pengguna berhasil dihapus';
    header('Location: admin_users.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Pengguna</title>
    <link rel="stylesheet" href="../style.css">
    <link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet">
</head>
<body>
<?php include 'admin_header.php'; ?>

<?php
// Pesan notifikasi
if (isset($_SESSION['message_success'])) {
    echo "<div class='message'><span>{$_SESSION['message_success']}</span></div>";
    unset($_SESSION['message_success']);
}
if (isset($_SESSION['message_error'])) {
    echo "<div class='message error'><span>{$_SESSION['message_error']}</span></div>";
    unset($_SESSION['message_error']);
}
?>

<div class="line4"></div>

<section class="add-user">
    <h1 class="title">Tambah Pengguna</h1>
    <form method="post">
        <div class="input-field">
            <label>Nama</label>
            <input type="text" name="nama" placeholder="Masukkan Nama Pengguna" required>
        </div>
        <div class="input-field">
            <label>Password</label>
            <input type="password" name="password" placeholder="Masukkan Password" required>
        </div>
        <div class="input-field">
            <label>Pilih Peran</label>
            <select name="role" required>
                <option selected disabled>Pilih Peran</option>
                <option value="admin">Admin</option>
                <option value="manajer">Manajer</option>
                <option value="dapur">Dapur</option>
            </select>
        </div>
        <input type="submit" name="tambah_user" class="btn" value="Tambah">
    </form>
</section>

<div class="line4"></div>

<section class="message-container">
    <h1 class="title">Daftar Pengguna</h1>
    <div class="user-box-container">
        <?php
        $users = mysqli_query($conn, "SELECT * FROM users ORDER BY id ASC") or die('Query gagal');
if (mysqli_num_rows($users) > 0) {
    while ($row = mysqli_fetch_assoc($users)) {
        ?>
        <div class="box">
            <p>User ID: <span><?= $row['id']; ?></span></p>
            <p>Nama: <span><?= $row['nama']; ?></span></p>
            <p>Password: <span><?= $row['password']; ?></span></p>
            <p>Role: <span><?= $row['role']; ?></span></p>
            <a href="admin_users.php?delete=<?= $row['id']; ?>" onclick="return confirm('Yakin Hapus Akun Pengguna?');" class="delete">Hapus</a>
        </div>
        <?php
    }
} else {
    echo '<div class="empty"><p>Belum Ada User!</p></div>';
}
?>
    </div>
</section>



<div class="line4"></div>
<script src="../script.js"></script>
</body>
</html>
