<?php
if (session_status() === PHP_SESSION_NONE) session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: ../views/login.php");
    exit();
}

include '../includes/header.php';


$mysqli = new mysqli("localhost", "root", "", "produse_igiena1");
$user_id = $_SESSION['user_id'];

$stmt = $mysqli->prepare("SELECT username, email, ai_assist, household_type, men, women, children, teens FROM users WHERE id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();
$stmt->close();
$mysqli->close();
?>

<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <title>Profilul meu - BobHygiene</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f4f7fb;
            margin: 0;
            padding: 0;
        }

        .container {
            max-width: 600px;
            margin: 40px auto;
            background-color: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.08);
        }

        h2 {
            color: #2196f3;
            margin-bottom: 20px;
            text-align: center;
        }

        .info {
            margin-bottom: 10px;
            font-size: 16px;
        }

        .info strong {
            color: #333;
        }

        .section {
            margin-top: 25px;
            padding-top: 15px;
            border-top: 1px solid #ddd;
        }

        .btn-edit {
            margin-top: 20px;
            display: inline-block;
            padding: 10px 20px;
            background: #2196f3;
            color: white;
            text-decoration: none;
            border-radius: 8px;
            font-weight: 600;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Profilul meu</h2>

    <div class="info"><strong>Utilizator:</strong> <?= htmlspecialchars($user['username']) ?></div>
    <div class="info"><strong>Email:</strong> <?= htmlspecialchars($user['email']) ?></div>
    <div class="info"><strong>AI activat:</strong> <?= $user['ai_assist'] ? '✅ Da' : '❌ Nu' ?></div>

    <?php if ($user['ai_assist']): ?>
        <div class="section">
            <div class="info"><strong>Tipologie gospodărie:</strong> <?= htmlspecialchars($user['household_type']) ?></div>
            <div class="info"><strong>Bărbați:</strong> <?= intval($user['men']) ?></div>
            <div class="info"><strong>Femei:</strong> <?= intval($user['women']) ?></div>
            <div class="info"><strong>Copii:</strong> <?= intval($user['children']) ?></div>
            <div class="info"><strong>Adolescenți:</strong> <?= intval($user['teens']) ?></div>
        </div>
        <a class="btn-edit" href="edit_ai.php">Modifică informațiile AI</a>
    <?php endif; ?>
</div>

</body>
</html>
