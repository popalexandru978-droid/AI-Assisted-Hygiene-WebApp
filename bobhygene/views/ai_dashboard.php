<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

require_once __DIR__ . '/../config/baseConnecting.php';
require_once __DIR__ . '/../ai/ai_generate_reminders.php';
genereazaReminders($_SESSION['user_id']);

$user_id = $_SESSION['user_id'];

// Reminder-ele active
$sql = "SELECT r.id as reminder_id, r.reminder_date, p.id as product_id, p.title, p.image
        FROM reminders r
        JOIN products p ON r.product_id = p.id
        WHERE r.user_id = ? AND r.status = 'pending'
        ORDER BY r.reminder_date ASC";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$reminders = $stmt->get_result();
?>

<?php include '../includes/header.php'; ?>

<main style="max-width: 800px; margin: 40px auto; padding: 0 20px;">
    <h2 style="text-align:center; margin-bottom: 30px;">🧠 Recomandări AI: Reînnoiește Produsele</h2>

    <?php if ($reminders->num_rows > 0): ?>
        <?php while ($row = $reminders->fetch_assoc()): ?>
            <div style="display: flex; align-items: center; justify-content: space-between; border: 1px solid #ddd; padding: 15px 20px; border-radius: 10px; margin-bottom: 20px;">
                <div style="display: flex; align-items: center;">
                    <img src="/bobhygene/<?= htmlspecialchars($row['image']) ?>" alt="<?= htmlspecialchars($row['title']) ?>" style="width: 60px; height: 60px; object-fit: cover; border-radius: 8px; margin-right: 20px;">
                    <div>
                        <strong><?= htmlspecialchars($row['title']) ?></strong><br>
                        Estimat epuizare: <em><?= htmlspecialchars($row['reminder_date']) ?></em>
                    </div>
                </div>
                <form method="post" action="/bobhygene/views/cart.php" style="margin: 0;">
                    <input type="hidden" name="product_id" value="<?= $row['product_id'] ?>">
                    <input type="hidden" name="quantity" value="1">
                    <button type="submit" style="background: #2196f3; color: white; padding: 6px 14px; border: none; border-radius: 6px; cursor: pointer;">
                        🛒 Adaugă în coș
                    </button>
                </form>
            </div>
        <?php endwhile; ?>
    <?php else: ?>
        <p style="text-align: center; color: #666;">🎉 Toate produsele tale sunt în regulă momentan!</p>
    <?php endif; ?>
</main>

<?php include '../includes/footer.php'; ?>
