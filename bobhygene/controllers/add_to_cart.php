<?php
session_start();

// Verificăm dacă s-a trimis ID produs
if (!isset($_GET['product_id'])) {
    header("Location: /bobhygene/views/products.php");
    exit;
}

$product_id = (int) $_GET['product_id'];
$selected_color = $_GET['color'] ?? null;

// Inițializăm coșul dacă nu există
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// Adăugăm produsul sau creștem cantitatea
if (isset($_SESSION['cart'][$product_id])) {
    $_SESSION['cart'][$product_id]++;
} else {
    $_SESSION['cart'][$product_id] = 1;
}

// Salvăm culoarea dacă există
if ($selected_color) {
    $_SESSION['cart_colors'][$product_id] = $selected_color;
}

// Redirecționare
header("Location: /bobhygene/views/cart.php");
exit;
