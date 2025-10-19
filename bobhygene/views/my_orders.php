<?php
session_start();
require_once __DIR__ . '/../config/baseConnecting.php';


if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

$user_id = $_SESSION['user_id'];
?>

<?php include '../includes/header.php'; ?>

<main style="max-width: 1000px; margin: 40px auto; padding: 0 20px;">
    <h2 style="text-align:center; margin-bottom: 30px;">📦 Comenzile Mele</h2>

    <?php
    $sql = "SELECT o.*, DATE_FORMAT(o.created_at, '%d %b %Y, %H:%i') as formatted_date
            FROM orders o
            WHERE o.user_id = ?
            ORDER BY o.created_at DESC";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $orders = $stmt->get_result();

    if ($orders && $orders->num_rows > 0):
        while ($order = $orders->fetch_assoc()):
    ?>
        <div style="border: 1px solid #ddd; border-radius: 12px; padding: 20px; margin-bottom: 30px; box-shadow: 0 2px 6px rgba(0,0,0,0.05);">
            <h3>Comanda #<?= $order['id'] ?> – <?= $order['formatted_date'] ?></h3>
            <p><strong>Status:</strong> <?= ucfirst($order['status']) ?> | <strong>Plată:</strong> <?= $order['payment_method'] ?> | <strong>Total:</strong> <?= number_format($order['total'], 2) ?> lei</p>

            <hr style="margin: 15px 0;">

            <?php
            $order_id = $order['id'];
            $items_sql = "SELECT oi.*, p.title, p.image, p.price
                          FROM order_items oi
                          JOIN products p ON oi.product_id = p.id
                          WHERE oi.order_id = ?";
            $items_stmt = $conn->prepare($items_sql);
            $items_stmt->bind_param("i", $order_id);
            $items_stmt->execute();
            $items = $items_stmt->get_result();

            while ($item = $items->fetch_assoc()):
            ?>
                <div style="display: flex; align-items: center; margin-bottom: 15px;">
                    <img src="/bobhygene/<?= htmlspecialchars($item['image']) ?>" alt="<?= htmlspecialchars($item['title']) ?>" style="width: 60px; height: 60px; object-fit: cover; border-radius: 8px; margin-right: 15px;">
                    <div>
                        <strong><?= htmlspecialchars($item['title']) ?></strong><br>
                        Cantitate: <?= $item['quantity'] ?>
                        <?= $item['selected_color'] ? '| Culoare: ' . htmlspecialchars($item['selected_color']) : '' ?><br>
                        Preț unitar: <?= number_format($item['price'], 2) ?> lei
                    </div>
                </div>
            <?php endwhile; ?>
        </div>
    <?php
        endwhile;
    else:
        echo '<p style="text-align: center; color: #666;">Nu ai comenzi plasate încă.</p>';
    endif;
    ?>
</main>

<?php include '../includes/footer.php'; ?>
