<?php
// /views/products.php
session_start();
require_once __DIR__ . '/../config/baseConnecting.php';

/**
 * Returnează rândurile ca array asociativ indiferent dacă $conn e mysqli sau PDO.
 */
function db_fetch_all($conn, string $sql): array {
    // mysqli
    if ($conn instanceof mysqli) {
        $res = $conn->query($sql);
        if ($res === false) {
            throw new RuntimeException("Eroare SQL: " . $conn->error);
        }
        $rows = [];
        while ($r = $res->fetch_assoc()) { $rows[] = $r; }
        $res->free();
        return $rows;
    }

    // PDO
    if ($conn instanceof PDO) {
        $stmt = $conn->query($sql);
        if ($stmt === false) {
            $info = $conn->errorInfo();
            throw new RuntimeException("Eroare SQL: " . ($info[2] ?? 'necunoscută'));
        }
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    throw new RuntimeException("Conexiune DB invalidă: \$conn trebuie să fie mysqli sau PDO.");
}

try {
    $products = db_fetch_all($conn, "SELECT id, title, category, price, old_price, quantity, image, color_options FROM products ORDER BY created_at DESC");
    $dbError  = null;
} catch (Throwable $e) {
    $products = [];
    $dbError  = $e->getMessage();
}

include '../includes/header.php';
?>
<main style="max-width: 1100px; margin: 40px auto; padding: 0 20px;">
    <h2 style="text-align: center; margin-bottom: 30px;">🛍️ Produse de igienă disponibile</h2>

    <?php if ($dbError): ?>
        <div style="max-width:800px;margin:0 auto 24px;color:#b91c1c;background:#fee2e2;border:1px solid #fecaca;border-radius:10px;padding:12px 14px;">
            <strong>Eroare bază de date:</strong> <?= htmlspecialchars($dbError) ?>
        </div>
    <?php endif; ?>

    <?php if (count($products) > 0): ?>
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 25px;">
            <?php foreach ($products as $row): ?>
                <?php
                    $title = htmlspecialchars($row['title']);
                    $imgRel = trim((string)$row['image']);
                    $img = $imgRel !== '' ? '/bobhygene/' . ltrim($imgRel, '/') : '/bobhygene/uploads/placeholder.jpg';
                    $price = number_format((float)$row['price'], 2);
                    $old   = isset($row['old_price']) ? (float)$row['old_price'] : 0.0;
                ?>
                <div style="background: white; border-radius: 12px; box-shadow: 0 4px 12px rgba(0,0,0,0.06); overflow: hidden; padding-bottom: 16px;">
                    <img src="<?= htmlspecialchars($img) ?>" alt="<?= $title ?>"
                         style="width: 100%; height: 180px; object-fit: cover; border-bottom: 1px solid #eee;">

                    <div style="padding: 15px;">
                        <h4 style="margin: 0 0 10px; font-size: 18px;"><?= $title ?></h4>
                        <p style="margin: 0 0 10px; color: #666;">
                            <?= $price ?> lei
                            <?php if ($old > 0): ?>
                                <span style="margin-left:8px;color:#9ca3af;text-decoration:line-through;">
                                    <?= number_format($old, 2) ?> lei
                                </span>
                            <?php endif; ?>
                        </p>

                        <form method="post" action="/bobhygene/views/cart.php">
                            <input type="hidden" name="product_id" value="<?= (int)$row['id'] ?>">
                            <input type="hidden" name="quantity" value="1">
                            <button type="submit" style="background-color: #2196f3; color: white; border: none; padding: 8px 14px; border-radius: 6px; cursor: pointer;">
                                ➕ Adaugă în coș
                            </button>
                        </form>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <p style="text-align: center; color: #888;">Momentan nu există produse disponibile.</p>
    <?php endif; ?>
</main>
<?php include '../includes/footer.php'; ?>
