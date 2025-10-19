<?php
session_start(); // ✅ sesiunea este necesară dacă folosești datele userului
include('../includes/header.php');

// (opțional) curățăm coșul dacă n-a fost deja șters în stripe_payment.php
unset($_SESSION['cart']);
unset($_SESSION['cart_colors']);
?>

<div class="container my-5 text-center">
    <h1 class="text-success mb-4">✅ Plata a fost efectuată cu succes!</h1>
    <p>Îți mulțumim, comanda ta este înregistrată.</p>
    <a href="/bobhygene/views/products.php" class="btn btn-primary mt-4">Înapoi la produse</a>
</div>

<?php include('../includes/footer.php'); ?>
