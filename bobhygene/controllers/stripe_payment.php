<?php
require __DIR__ . '/../vendor/autoload.php'; // ✅

session_start();
include('../config/baseConnecting.php');

// Cheia reală a fost eliminată pentru securitate înainte de upload-ul pe GitHub.
// TODO: Înlocuiește cu variabilă de mediu în producție.
\Stripe\Stripe::setApiKey('SK_TEST_YOUR_FAKE_KEY_FOR_GITHUB');

if (!isset($_SESSION['cart']) || empty($_SESSION['cart'])) {
    echo "<script>alert('Coșul este gol.'); window.location.href='cart.php';</script>";
    exit;
}

$total = 0;
foreach ($_SESSION['cart'] as $product_id => $qty) {
    // presupunem că ai produsul în baza de date
    $result = mysqli_query($conn, "SELECT * FROM products WHERE id = $product_id LIMIT 1");
    $product = mysqli_fetch_assoc($result);
    $total += $qty * $product['price'];
}

if ($total <= 0) {
    echo "<script>alert('Valoare invalidă.'); window.location.href='cart.php';</script>";
    exit;
}

$checkout_session = \Stripe\Checkout\Session::create([
    'payment_method_types' => ['card'],
    'line_items' => [[
        'price_data' => [
            'currency' => 'ron',
            'product_data' => [
                'name' => 'Comandă Bob Hygiene',
            ],
            'unit_amount' => $total * 100, // conversie în bani (1 RON = 100 bani)
        ],
        'quantity' => 1,
    ]],
    'mode' => 'payment',
   'success_url' => 'http://localhost/bobhygene/views/thank_you.php',
'cancel_url' => 'http://localhost/bobhygene/views/cart.php',


]);

header("Location: " . $checkout_session->url);
exit;
