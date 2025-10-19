<?php
require_once __DIR__ . '/../config/baseConnecting.php';
require_once __DIR__ . '/ai_estimator.php';

function genereazaReminders($user_id) {
    global $conn;

    // Obține utilizatorul
    $user_sql = "SELECT * FROM users WHERE id = ?";
    $stmt = $conn->prepare($user_sql);
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $user_result = $stmt->get_result();
    $user = $user_result->fetch_assoc();

    // Selectează comenzile + produse
    $sql = "SELECT p.*, oi.product_id, o.created_at
            FROM order_items oi
            JOIN orders o ON oi.order_id = o.id
            JOIN products p ON oi.product_id = p.id
            WHERE o.user_id = ?
            ORDER BY o.created_at DESC";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $results = $stmt->get_result();

    $verificate = [];

    while ($row = $results->fetch_assoc()) {
        $product_id = $row['product_id'];
        if (in_array($product_id, $verificate)) continue;
        $verificate[] = $product_id;

        $data_comanda = new DateTime($row['created_at']);
        $zile_durata = estimeazaZileConsum($row, $user);
        $data_expirare = clone $data_comanda;
        $data_expirare->modify("+$zile_durata days");

        $azi = new DateTime();
        $diff = $azi->diff($data_expirare)->days;

        // Condiție pentru reminder
        if ($data_expirare > $azi && $diff <= 10) {
            // Verifică dacă există deja reminder PENDING
            $check_sql = "SELECT COUNT(*) as total FROM reminders 
                          WHERE user_id = ? AND product_id = ? AND status = 'pending'";
            $check = $conn->prepare($check_sql);
            $check->bind_param("ii", $user_id, $product_id);
            $check->execute();
            $check_result = $check->get_result();
            $row_check = $check_result->fetch_assoc();

            // Inserare doar dacă nu există deja
            if ((int)$row_check['total'] === 0) {
                $reminder_date = date('Y-m-d');
                $insert_sql = "INSERT INTO reminders (product_id, user_id, reminder_date, status)
                               VALUES (?, ?, ?, 'pending')";
                $insert = $conn->prepare($insert_sql);
                $insert->bind_param("iis", $product_id, $user_id, $reminder_date);
                $insert->execute();
            }
        }
    }
}
