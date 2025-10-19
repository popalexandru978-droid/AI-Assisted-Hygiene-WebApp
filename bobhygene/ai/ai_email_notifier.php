<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require_once __DIR__ . '/../vendor/autoload.php';
require_once __DIR__ . '/../config/baseConnecting.php';

// Selectează userii care au remindere active PENTRU AZI
$sql = "SELECT u.id, u.email, u.username 
        FROM users u 
        JOIN reminders r ON u.id = r.user_id 
        WHERE r.status = 'pending' AND r.reminder_date = CURDATE()
        GROUP BY u.id";
$result = $conn->query($sql);

while ($user = $result->fetch_assoc()) {
    $user_id = $user['id'];
    $to = $user['email'];
    $username = $user['username'];

    // Obține produsele ce necesită reînnoire azi
    $prod_sql = "SELECT p.title, r.reminder_date, r.id AS reminder_id
                 FROM reminders r 
                 JOIN products p ON r.product_id = p.id 
                 WHERE r.user_id = ? AND r.status = 'pending' AND r.reminder_date = CURDATE()";
    $stmt = $conn->prepare($prod_sql);
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $products = $stmt->get_result();

    $body = "<h3>Salut, <strong>$username</strong>!</h3>";
    $body .= "<p>Următoarele produse sunt aproape de epuizare:</p><ul>";

    $reminder_ids = [];

    while ($p = $products->fetch_assoc()) {
        $body .= "<li><strong>{$p['title']}</strong> – estimat epuizare: <em>{$p['reminder_date']}</em></li>";
        $reminder_ids[] = $p['reminder_id'];
    }

    $body .= "</ul><p>Îți recomandăm să le reînnoiești din <a href='http://localhost/bobhygene/views/ai_dashboard.php'>panoul AI</a>.</p>";
    $body .= "<br><p>Cu grijă,<br><strong>Echipa BobHygiene 🧼</strong></p>";

    // Trimite emailul
    $mail = new PHPMailer(true);
try {
    $mail->isSMTP();
    $mail->Host       = 'smtp.gmail.com';
    $mail->SMTPAuth   = true;
    $mail->Username   = 'testioan950@gmail.com';
    $mail->Password   = 'hszjdnoxggtpflgz'; // App Password
    $mail->SMTPSecure = 'tls';
    $mail->Port       = 587;

    $mail->CharSet    = 'UTF-8';
    $mail->Encoding   = 'base64';

    $mail->setFrom('testioan950@gmail.com', 'BobHygiene AI Notifier');
    $mail->addAddress($to);

    $mail->isHTML(true);
    $mail->Subject = '🔔 BobHygiene – Ai produse aproape de epuizare';
    $mail->Body    = $body;


        $mail->send();
        echo "✅ Email trimis cu succes către <strong>$to</strong><br>";

        // Update status la completed pentru toate reminder-ele trimise
        if (!empty($reminder_ids)) {
            $id_string = implode(',', $reminder_ids);
            $conn->query("UPDATE reminders SET status = 'completed' WHERE id IN ($id_string)");
        }

    } catch (Exception $e) {
        echo "❌ Eroare email către $to: <strong>{$mail->ErrorInfo}</strong><br>";
    }
}
?>
