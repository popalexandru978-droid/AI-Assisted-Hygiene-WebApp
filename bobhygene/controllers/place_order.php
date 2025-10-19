<?php
session_start();
include('../config/baseConnecting.php');

if (!isset($_SESSION['user_id'])) {
    echo "<script>alert('Trebuie să fii logat pentru a finaliza comanda.'); window.location.href='../views/login.php';</script>";
    exit;
}

if (!isset($_SESSION['cart']) || empty($_SESSION['cart'])) {
    echo "<script>alert('Coșul tău este gol.'); window.location.href='../views/products.php';</script>";
    exit;
}

$user_id = $_SESSION['user_id'];
$total = $_POST['total_price'] ?? 0;
$cart = $_SESSION['cart'];
$colors = $_SESSION['cart_colors'] ?? [];

if ($total <= 0) {
    echo "<script>alert('Valoare totală invalidă.'); window.location.href='../views/cart.php';</script>";
    exit;
}

$payment_method = $_SESSION['payment_method'] ?? 'cash';
$status = ($payment_method === 'card') ? 'paid' : 'pending';

// 1. Salvăm comanda
$query = "INSERT INTO orders (user_id, total, payment_method, status) VALUES (?, ?, ?, ?)";
$stmt = mysqli_prepare($conn, $query);
mysqli_stmt_bind_param($stmt, "idss", $user_id, $total, $payment_method, $status);
mysqli_stmt_execute($stmt);
$order_id = mysqli_insert_id($conn);

// Inițializăm array pentru produse afișate în thank_you
$_SESSION['last_order_items'] = [];

// 2. Salvăm fiecare produs + actualizăm reminder
foreach ($cart as $product_id => $quantity) {
    $color = $colors[$product_id] ?? null;

    // Obținem titlul produsului pentru afișare în sesiune
    $q = mysqli_query($conn, "SELECT title FROM products WHERE id = $product_id LIMIT 1");
    $title = mysqli_fetch_assoc($q)['title'] ?? 'Produs necunoscut';

    // Inserăm în order_items
    $stmt_item = mysqli_prepare($conn, "INSERT INTO order_items (order_id, product_id, quantity, selected_color) VALUES (?, ?, ?, ?)");
    mysqli_stmt_bind_param($stmt_item, "iiis", $order_id, $product_id, $quantity, $color);
    mysqli_stmt_execute($stmt_item);

    // ✅ Update reminder la completed
    $stmt_reminder = mysqli_prepare($conn, "UPDATE reminders SET status = 'completed' 
        WHERE user_id = ? AND product_id = ? AND status = 'pending'");
    mysqli_stmt_bind_param($stmt_reminder, "ii", $user_id, $product_id);
    mysqli_stmt_execute($stmt_reminder);

    // ✅ Salvăm în sesiune pentru thank_you.php
    $_SESSION['last_order_items'][] = [
        'title' => $title,
        'quantity' => $quantity
    ];
}

// 3. Golește coșul
unset($_SESSION['cart'], $_SESSION['cart_colors'], $_SESSION['payment_method'], $_SESSION['total_price']);

// 4. Redirect
header("Location: ../views/thank_you.php");
exit;
