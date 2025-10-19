<?php
session_start();
require_once __DIR__ . '/../config/baseConnecting.php';

// ✅ Verificare login
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$order_items = [];
$total = 0;

// ✅ Preluare produse din coș
if (isset($_SESSION['cart']) && !empty($_SESSION['cart'])) {
    foreach ($_SESSION['cart'] as $product_id => $qty) {
        $stmt = $conn->prepare("SELECT id, title, price FROM products WHERE id = ?");
        $stmt->bind_param("i", $product_id);
        $stmt->execute();
        $result = $stmt->get_result()->fetch_assoc();

        if ($result) {
            $subtotal = $result['price'] * $qty;
            $total += $subtotal;
            $order_items[] = [
                'product_id' => $result['id'],
                'title' => $result['title'],
                'quantity' => $qty
            ];
        }
    }

    // ✅ Salvăm comanda în DB
    $stmt = $conn->prepare("INSERT INTO orders (user_id, total, created_at, payment_method, status) VALUES (?, ?, NOW(), 'card', 'completed')");
    $stmt->bind_param("id", $user_id, $total);
    $stmt->execute();
    $order_id = $stmt->insert_id;

    // ✅ Salvăm fiecare produs
    $stmt = $conn->prepare("INSERT INTO order_items (order_id, product_id, quantity) VALUES (?, ?, ?)");
    foreach ($order_items as $item) {
        $stmt->bind_param("iii", $order_id, $item['product_id'], $item['quantity']);
        $stmt->execute();
    }

    // ✅ Salvăm detaliile pentru afișare
    $_SESSION['last_order_items'] = $order_items;

    // ✅ Golește coșul
    unset($_SESSION['cart']);
}

include_once("../includes/header.php");
?>

<div style="max-width: 700px; margin: 60px auto; padding: 40px; background: #ffffff; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); text-align: center;">
    <h2 style="color: #28a745;">🎉 Comanda a fost plasată cu succes!</h2>
    <p style="margin-top: 20px; font-size: 18px;">
        Îți mulțumim pentru achiziție, <strong><?= $_SESSION['username'] ?? 'Utilizator' ?></strong>!
    </p>

    <p style="font-size: 16px; color: #444;">
        🧠 <em>Reminder-ul tău AI a fost actualizat automat pe baza comenzii tale. Estimările viitoare vor fi mai precise.</em>
    </p>

    <div style="margin: 30px auto;">
        <a href="products.php" style="margin: 10px; padding: 12px 24px; background-color: #2196f3; color: white; border-radius: 6px; text-decoration: none;">
            🛍️ Continuă cumpărăturile
        </a>
        <a href="ai_dashboard.php" style="margin: 10px; padding: 12px 24px; background-color: #4caf50; color: white; border-radius: 6px; text-decoration: none;">
            🧠 Vezi Recomandările AI
        </a>
    </div>

    <hr style="margin: 40px 0;">

    <h4>📦 Produse achiziționate:</h4>
    <?php if (!empty($_SESSION['last_order_items'])): ?>
        <ul style="list-style: none; padding: 0; margin-top: 20px;">
            <?php foreach ($_SESSION['last_order_items'] as $item): ?>
                <li style="margin-bottom: 12px;">
                    ✔️ <strong><?= htmlspecialchars($item['title']) ?></strong> — <?= $item['quantity'] ?> buc.
                </li>
            <?php endforeach; ?>
        </ul>
    <?php else: ?>
        <p>(Nu există detalii despre produsele comandate în sesiune.)</p>
    <?php endif; ?>
</div>

<?php include_once("../includes/footer.php"); ?>
