<?php
session_start();

$method = $_POST['payment_method'] ?? '';
$total = $_POST['total_price'] ?? 0;

// Salvăm metoda de plată în sesiune
$_SESSION['payment_method'] = $method;

if ($method === 'card') {
    // Redirecționare către Stripe
    $_SESSION['total_price'] = $total;
    header("Location: stripe_payment.php");
    exit;
} elseif ($method === 'cash') {
    // Verifică dacă utilizatorul este logat
    if (!isset($_SESSION['user_id'])) {
        echo "<script>
            alert('Trebuie să fii logat pentru a putea finaliza comanda.');
            window.location.href='/bobhygene/views/login.php';
        </script>";
        exit;
    }

    // Redirecționare spre salvare comandă internă
    $_POST['total_price'] = $total;
    include('place_order.php');
    exit;
} else {
    echo "<script>
        alert('Te rugăm să selectezi o metodă de plată.');
        window.location.href='/bobhygene/views/checkout.php';
    </script>";
    exit;
}
