<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$mysqli = new mysqli("localhost", "root", "", "produse_igiena1");
$success = false;
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $tipologie = $_POST['household_type'];
    $men = intval($_POST['men']);
    $women = intval($_POST['women']);
    $children = intval($_POST['children']);
    $teens = intval($_POST['teens']);

    $stmt = $mysqli->prepare("UPDATE users SET ai_assist = 1, household_type = ?, men = ?, women = ?, children = ?, teens = ? WHERE id = ?");
    $stmt->bind_param("siiiii", $tipologie, $men, $women, $children, $teens, $_SESSION['user_id']);

    if ($stmt->execute()) {
        $success = true;
    } else {
        $error = "Eroare la activarea AI.";
    }

    $stmt->close();
    $mysqli->close();
}
?>

<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <title>Activează AI - BobHygiene</title>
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
            margin-bottom: 20px;
            color: #2196f3;
            text-align: center;
        }

        label {
            display: block;
            margin: 15px 0 5px;
            font-weight: 500;
        }

        input, select {
            width: 100%;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 8px;
            box-sizing: border-box;
        }

        button {
            width: 100%;
            margin-top: 25px;
            padding: 12px;
            background-color: #2196f3;
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            cursor: pointer;
        }

        .success {
            background: #d4edda;
            color: #155724;
            padding: 10px;
            margin-top: 20px;
            border-radius: 6px;
            text-align: center;
        }

        .error {
            background: #f8d7da;
            color: #721c24;
            padding: 10px;
            margin-top: 20px;
            border-radius: 6px;
            text-align: center;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>✨ Activează AI-ul pentru contul tău</h2>

   <?php if ($success): ?>
    <div class="success">AI-ul a fost activat cu succes! 🎉 Vei fi redirecționat...</div>
    <script>
        setTimeout(function() {
            window.location.href = "/bobhygene/index.php";
        }, 3000); // redirecționează după 3 secunde
    </script>
<?php elseif ($error): ?>
    <div class="error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="post" action="">
        <label for="household_type">Tipologie gospodărie</label>
        <select name="household_type" required>
            <option value="1_adult">1 adult</option>
            <option value="2_adulti">2 adulți</option>
            <option value="2_adulti_1_copil">2 adulți + 1 copil</option>
            <option value="2_adulti_2_copii">2 adulți + 2 copii</option>
            <option value="personalizat">Personalizat</option>
        </select>

        <label>Bărbați</label>
        <input type="number" name="men" min="0" value="0">

        <label>Femei</label>
        <input type="number" name="women" min="0" value="0">

        <label>Copii</label>
        <input type="number" name="children" min="0" value="0">

        <label>Adolescenți</label>
        <input type="number" name="teens" min="0" value="0">

        <button type="submit">Activează AI-ul</button>
    </form>
</div>

</body>
</html>
