<?php
session_start();
include('../config/baseConnecting.php');
include('../includes/header.php');

if (!isset($_SESSION['cart']) || empty($_SESSION['cart'])) {
    echo "<script>alert('Coșul este gol.'); window.location.href='products.php';</script>";
    exit;
}

$cart_items = $_SESSION['cart'];
$total_price = 0;
$products = [];

$ids = implode(',', array_keys($cart_items));
$query = "SELECT * FROM products WHERE id IN ($ids)";
$result = mysqli_query($conn, $query);

while ($product = mysqli_fetch_assoc($result)) {
    $product['quantity'] = $cart_items[$product['id']];
    $product['total'] = $product['quantity'] * $product['price'];
    $products[] = $product;
    $total_price += $product['total'];
}
?>

<div class="container my-5">
    <h1 class="text-center mb-4">Finalizare Comandă</h1>

    <table class="table table-bordered text-center">
        <thead>
            <tr>
                <th>Produs</th>
                <th>Imagine</th>
                <th>Preț</th>
                <th>Cantitate</th>
                <th>Total</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($products as $p): ?>
                <tr>
                    <td><?= htmlspecialchars($p['title']) ?></td>
                    <td><img src="<?= htmlspecialchars($p['image']) ?>" alt="img" style="height: 50px;"></td>
                    <td><?= number_format($p['price'], 2) ?> RON</td>
                    <td><?= $p['quantity'] ?></td>
                    <td><?= number_format($p['total'], 2) ?> RON</td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <h3 class="text-end">Total de plată: <?= number_format($total_price, 2) ?> RON</h3>

    <form action="/bobhygene/controllers/process_payment.php" method="POST">

        <input type="hidden" name="total_price" value="<?= $total_price ?>">

        <div class="mb-3 text-start">
            <label for="payment_method" class="form-label">Metodă de plată:</label>
            <select class="form-select" name="payment_method" required>
                <option value="">Selectează metoda</option>
                <option value="card">Card (Stripe)</option>
                <option value="cash">Ramburs (la livrare)</option>
            </select>
        </div>

        <button type="submit" class="btn btn-success btn-lg">Confirmă comanda</button>
    </form>
</div>

<?php include('../includes/footer.php'); ?>
