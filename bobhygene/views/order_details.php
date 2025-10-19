<?php
session_start();
include('../config/baseConnecting.php');
include('../includes/header.php');

if (!isset($_SESSION['user_id'])) {
    echo "<script>alert('Trebuie să fii logat pentru a accesa această pagină.'); window.location.href='login.php';</script>";
    exit;
}

$user_id = $_SESSION['user_id'];
$order_id = $_GET['order_id'] ?? null;

if (!$order_id) {
    echo "<script>alert('Comandă invalidă.'); window.location.href='my_orders.php';</script>";
    exit;
}

// Verificăm dacă comanda aparține userului
$stmt = mysqli_prepare($conn, "SELECT * FROM orders WHERE id = ? AND user_id = ?");
mysqli_stmt_bind_param($stmt, "ii", $order_id, $user_id);
mysqli_stmt_execute($stmt);
$order_result = mysqli_stmt_get_result($stmt);

if (mysqli_num_rows($order_result) === 0) {
    echo "<script>alert('Comanda nu există sau nu îți aparține.'); window.location.href='my_orders.php';</script>";
    exit;
}

$order = mysqli_fetch_assoc($order_result);

// Obținem produsele comenzii
$query = "
    SELECT p.title, p.image, p.price, oi.quantity, oi.selected_color
    FROM order_items oi
    JOIN products p ON oi.product_id = p.id
    WHERE oi.order_id = ?
";
$stmt_items = mysqli_prepare($conn, $query);
mysqli_stmt_bind_param($stmt_items, "i", $order_id);
mysqli_stmt_execute($stmt_items);
$items_result = mysqli_stmt_get_result($stmt_items);
?>

<div class="container my-5">
    <h2 class="mb-4 text-center">Detalii Comandă #<?= $order['id'] ?></h2>

    <p><strong>Metodă de plată:</strong> <?= ucfirst($order['payment_method']) ?></p>
    <p><strong>Status:</strong> 
        <?php if ($order['status'] === 'paid'): ?>
            <span class="badge bg-success">Plătită</span>
        <?php else: ?>
            <span class="badge bg-warning text-dark">Neplătită</span>
        <?php endif; ?>
    </p>
    <p><strong>Data:</strong> <?= date('d.m.Y H:i', strtotime($order['created_at'])) ?></p>

    <table class="table table-bordered text-center mt-4">
        <thead>
            <tr>
                <th>Produs</th>
                <th>Imagine</th>
                <th>Cantitate</th>
                <th>Culoare</th>
                <th>Preț unitar</th>
                <th>Total</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($item = mysqli_fetch_assoc($items_result)): ?>
                <tr>
                    <td><?= htmlspecialchars($item['title']) ?></td>
                    <td><img src="<?= $item['image'] ?>" style="height: 50px;"></td>
                    <td><?= $item['quantity'] ?></td>
                    <td><?= $item['selected_color'] ?? '-' ?></td>
                    <td><?= number_format($item['price'], 2) ?> RON</td>
                    <td><?= number_format($item['price'] * $item['quantity'], 2) ?> RON</td>
                </tr>
            <?php endwhile; ?>
        </tbody>
    </table>

    <a href="/bobhygene/views/my_orders.php" class="btn btn-secondary mt-3">Înapoi la Comenzile Mele</a>
</div>

<?php include('../includes/footer.php'); ?>
