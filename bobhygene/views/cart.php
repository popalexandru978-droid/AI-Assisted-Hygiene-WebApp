<?php
session_start();
require_once __DIR__ . '/../config/baseConnecting.php';

// ✅ Adăugare / ștergere produse
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['remove_id'])) {
        $remove_id = (int)$_POST['remove_id'];
        unset($_SESSION['cart'][$remove_id]);
        header('Location: cart.php');
        exit();
    }

    if (isset($_POST['product_id'])) {
        $product_id = (int)$_POST['product_id'];
        $quantity = (int)($_POST['quantity'] ?? 1);

        if (!isset($_SESSION['cart'])) $_SESSION['cart'] = [];
        $_SESSION['cart'][$product_id] = ($_SESSION['cart'][$product_id] ?? 0) + $quantity;

        header('Location: cart.php');
        exit();
    }
}
?>

<?php include '../includes/header.php'; ?>

<main style="max-width: 1000px; margin: 40px auto; padding: 0 20px;">
    <h2 style="text-align:center; margin-bottom: 30px;">🧺 Coșul meu</h2>

    <?php
    $total_general = 0;

    if (!empty($_SESSION['cart'])):
        $product_ids = implode(',', array_keys($_SESSION['cart']));
        $sql = "SELECT * FROM products WHERE id IN ($product_ids)";
        $result = $conn->query($sql);
    ?>

    <div style="overflow-x:auto;">
    <form id="orderForm" method="post">
        <table style="width:100%; border-collapse: collapse; font-size: 15px;">
            <thead>
                <tr style="background:#f9f9f9;">
                    <th style="padding:10px;">Produs</th>
                    <th style="padding:10px;">Imagine</th>
                    <th style="padding:10px;">Cantitate</th>
                    <th style="padding:10px;">Preț</th>
                    <th style="padding:10px;">Total</th>
                    <th style="padding:10px;">Acțiune</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = $result->fetch_assoc()):
                    $pid = $row['id'];
                    $qty = $_SESSION['cart'][$pid];
                    $total = $row['price'] * $qty;
                    $total_general += $total;
                ?>
                <tr style="border-bottom: 1px solid #ddd;">
                    <td style="padding:10px;"><?= htmlspecialchars($row['title']) ?></td>
                    <td style="padding:10px;"><img src="/bobhygene/<?= htmlspecialchars($row['image']) ?>" width="50"></td>
                    <td style="padding:10px;"><?= $qty ?></td>
                    <td style="padding:10px;"><?= number_format($row['price'], 2) ?> lei</td>
                    <td style="padding:10px;"><?= number_format($total, 2) ?> lei</td>
                    <td style="padding:10px;">
                        <form method="post" style="display:inline;">
                            <input type="hidden" name="remove_id" value="<?= $pid ?>">
                            <button type="submit" style="background:#f44336; color:white; border:none; padding:5px 10px; border-radius:5px; cursor:pointer;">
                                🗑
                            </button>
                        </form>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>

        <h3 style="text-align:right; margin-top: 20px;">💰 Total general: <?= number_format($total_general, 2) ?> lei</h3>

        <div style="text-align: right; margin-top: 20px;">
            <input type="hidden" name="total_price" value="<?= number_format($total_general, 2, '.', '') ?>">

            <label for="payment_method"><strong>Metodă de plată:</strong></label>
            <select name="payment_method" id="payment_method" required style="margin-left: 10px; padding: 6px 10px;">
                <option value="cash">Cash la livrare</option>
                <option value="card">Card (Stripe)</option>
            </select>

            <br><br>
            <button type="submit" style="background:#4caf50; color:white; padding:10px 18px; border-radius:8px; border:none; cursor:pointer;">
                🧾 Finalizează comanda
            </button>
        </div>
    </form>
    </div>

    <?php else: ?>
        <p style="text-align:center;">🕳️ Coșul tău este gol.</p>
    <?php endif; ?>
</main>

<script>
document.getElementById("orderForm")?.addEventListener("submit", function(e) {
    e.preventDefault();
    const method = document.getElementById("payment_method").value;
    const form = e.target;
    if (method === "card") {
        form.action = "/bobhygene/controllers/stripe_payment.php";
    } else {
        form.action = "/bobhygene/controllers/place_order.php";
    }
    form.submit();
});
</script>

<?php include '../includes/footer.php'; ?>
