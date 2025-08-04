<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
$session_id = session_id();

include 'connection.php';
?>
<header class="header">
    <div class="flex">
        <a href="index.php" class="logo"><img src="img/logo.png" style="height: 100px;"></a>

        <div class="icons">
            <?php
            $select_cart = mysqli_query($conn, "SELECT * FROM cart WHERE session_id='$session_id'") or die(mysqli_error($conn));
$cart_num_rows = mysqli_num_rows($select_cart);
?>
            <a href="cart.php" class="cart-icon"><i class="bi bi-cart"><sup><?= $cart_num_rows ?></sup></i></a>
        </div>
    </div>
</header>
