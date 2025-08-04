<?php
include '../connection.php';
session_start();

if (isset($_POST['submit-btn'])) {
    $nama = mysqli_real_escape_string($conn, $_POST['name']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);

    // Cek data user
    $query = mysqli_query($conn, "SELECT * FROM users WHERE nama = '$nama' AND password = '$password'");

    if (mysqli_num_rows($query) > 0) {
        $user = mysqli_fetch_assoc($query);

        $_SESSION['user_nama'] = $user['nama'];
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_role'] = $user['role']; // Simpan role

        // Arahkan ke halaman sesuai role
        if ($user['role'] == 'admin') {
            header('Location: admin_panel.php');
        } elseif ($user['role'] == 'manajer') {
            header('Location: ../manajer/manajer_panel.php');
        } elseif ($user['role'] == 'dapur') {
            header('Location: ../dapur.php');
        }
        exit;

    } else {
        $message[] = 'Nama atau Password salah!';
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Halaman Login</title>
    <!-- Box Icons -->
    <link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../style.css">
</head>
<body>

<?php
if (isset($_SESSION['message_success'])) {
    echo "<div class='message'>{$_SESSION['message_success']}</div>";
    unset($_SESSION['message_success']);
}
?>

<section class="form-container">
  <div class="form-wrapper">
    <div class="form-image">
      <img src="../img/login (2).png" alt="Ilustrasi" />
    </div>

    <div class="form-box">
      <?php if (isset($message)) {
          foreach ($message as $msg) {
              echo "<div class='message'><span>$msg</span></div>";
          }
      } ?>

      <form method="post">
        <h1>Login</h1>

        <div class="input-field">
          <label>Masukkan nama Anda</label>
          <input type="text" name="name" placeholder="Nama" required>
        </div>

        <div class="input-field">
          <label>Masukkan password Anda</label>
          <input type="password" name="password" placeholder="Password" required>
        </div>

        <input type="submit" name="submit-btn" value="Login Sekarang" class="btn">
      </form>
    </div>
  </div>
</section>

</body>
</html>
