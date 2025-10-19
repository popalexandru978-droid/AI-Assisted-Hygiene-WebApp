<?php
session_start();

if (isset($_GET['product_id'])) {
    $id = (int) $_GET['product_id'];
    unset($_SESSION['cart'][$id]);
}

header("Location: cart.php");
exit;
