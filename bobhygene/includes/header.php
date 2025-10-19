<?php
if (session_status() === PHP_SESSION_NONE) session_start();

$is_logged_in = isset($_SESSION['user_id']);
$username = $_SESSION['username'] ?? '';
$ai_active = false;

// Dacă e logat, verificăm și statusul AI
if ($is_logged_in) {
    $mysqli = new mysqli("localhost", "root", "", "produse_igiena1");
    if (!$mysqli->connect_error) {
        $stmt = $mysqli->prepare("SELECT ai_assist FROM users WHERE id = ?");
        $stmt->bind_param("i", $_SESSION['user_id']);
        $stmt->execute();
        $result = $stmt->get_result()->fetch_assoc();
        $ai_active = $result && $result['ai_assist'] == 1;
        $stmt->close();
        $mysqli->close();
    }
}
?>

<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <title>BobHygiene</title>
    <link rel="stylesheet" href="/bobhygene/assets/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f4f7fb;
        }
        header {
            background-color: #2196f3;
            color: white;
            padding: 14px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .logo {
            font-size: 24px;
            font-weight: 600;
            text-decoration: none;
            color: white;
        }
        nav a {
            color: white;
            margin-left: 20px;
            text-decoration: none;
            font-weight: 500;
        }
        nav a:hover {
            text-decoration: underline;
        }
        .user-box {
            margin-left: 20px;
            font-size: 14px;
            color: #cce7ff;
        }
    </style>
</head>
<body>

<header>
    <a href="/bobhygene/index.php" class="logo">🧼 BobHygiene</a>

    <nav>
        <a href="/bobhygene/views/products.php">Produse</a>

        <?php if ($is_logged_in): ?>
            <a href="/bobhygene/views/cart.php">🛒 Coș</a>

            <?php if ($ai_active): ?>
                <a href="/bobhygene/views/ai_dashboard.php">🧠 Recomandări AI</a>
            <?php else: ?>
                <a href="/bobhygene/views/activate_ai.php" style="color: #ffeb3b; font-weight: 600;">✨ Activează AI</a>
            <?php endif; ?>

            <a href="/bobhygene/logout.php">🚪 Logout</a>
           <a href="/bobhygene/views/profile.php" class="user-box" title="Vezi profilul tău">👤 <?= htmlspecialchars($username) ?></a>

        <?php else: ?>
            <a href="/bobhygene/views/register.php">Înregistrare</a>
            <a href="/bobhygene/views/login.php">Autentificare</a>
        <?php endif; ?>
    </nav>
</header>
