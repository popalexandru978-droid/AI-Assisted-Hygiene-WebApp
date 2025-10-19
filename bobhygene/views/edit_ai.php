<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$mysqli = new mysqli("localhost", "root", "", "produse_igiena1");
$user_id = $_SESSION['user_id'];
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $tipologie = $_POST['household_type'];
    $men = intval($_POST['men']);
    $women = intval($_POST['women']);
    $children = intval($_POST['children']);
    $teens = intval($_POST['teens']);

    $stmt = $mysqli->prepare("UPDATE users SET household_type = ?, men = ?, women = ?, children = ?, teens = ? WHERE id = ?");
    $stmt->bind_param("siiiii", $tipologie, $men, $women, $children, $teens, $user_id);
   if ($stmt->execute()) {
    $stmt->close();
    $mysqli->close();
    header("Location: profile.php");
    exit();
}

    $stmt->close();
}

$stmt = $mysqli->prepare("SELECT household_type, men, women, children, teens FROM users WHERE id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();
$stmt->close();
$mysqli->close();
?>

<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <title>Editează AI - BobHygiene</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f4f7fb;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }

        .container {
            background: white;
            padding: 40px;
            border-radius: 16px;
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.1);
            width: 100%;
            max-width: 500px;
            box-sizing: border-box;
        }

        h2 {
            text-align: center;
            margin-bottom: 20px;
            color: #2196f3;
        }

        label {
            display: block;
            margin-top: 15px;
        }

        input, select {
            width: 100%;
            padding: 10px;
            margin-top: 5px;
            border: 1px solid #ccc;
            border-radius: 8px;
        }

        button {
            width: 100%;
            padding: 12px;
            background-color: #2196f3;
            color: white;
            border: none;
            border-radius: 8px;
            margin-top: 25px;
            font-size: 16px;
            cursor: pointer;
        }

        .success {
            background-color: #d4edda;
            padding: 12px;
            text-align: center;
            color: #155724;
            border-radius: 6px;
            margin-bottom: 15px;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Editează datele AI</h2>

    <?php if ($success): ?>
        <div class="success">✔️ Datele au fost actualizate cu succes!</div>
    <?php endif; ?>

    <form method="post">
        <label for="household_type">Tipologie gospodărie</label>
        <select name="household_type" required>
            <option value="1_adult" <?= $user['household_type'] == '1_adult' ? 'selected' : '' ?>>1 adult</option>
            <option value="2_adulti" <?= $user['household_type'] == '2_adulti' ? 'selected' : '' ?>>2 adulți</option>
            <option value="2_adulti_1_copil" <?= $user['household_type'] == '2_adulti_1_copil' ? 'selected' : '' ?>>2 adulți + 1 copil</option>
            <option value="2_adulti_2_copii" <?= $user['household_type'] == '2_adulti_2_copii' ? 'selected' : '' ?>>2 adulți + 2 copii</option>
            <option value="personalizat" <?= $user['household_type'] == 'personalizat' ? 'selected' : '' ?>>Personalizat</option>
        </select>

        <label>Bărbați</label>
        <input type="number" name="men" value="<?= intval($user['men']) ?>" min="0">

        <label>Femei</label>
        <input type="number" name="women" value="<?= intval($user['women']) ?>" min="0">

        <label>Copii</label>
        <input type="number" name="children" value="<?= intval($user['children']) ?>" min="0">

        <label>Adolescenți</label>
        <input type="number" name="teens" value="<?= intval($user['teens']) ?>" min="0">

        <button type="submit">Salvează modificările</button>
    </form>
</div>

</body>
</html>
