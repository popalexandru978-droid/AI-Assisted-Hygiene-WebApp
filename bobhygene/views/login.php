<?php
session_start();
if (isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="ro">
<head>
    <meta charset="UTF-8">
    <title>Autentificare - BobHygiene</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background: #f4f6fa;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }

        .login-container {
            background: white;
            padding: 40px;
            border-radius: 16px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
            width: 100%;
            max-width: 400px;
            box-sizing: border-box;
            text-align: center;
        }

        .login-container h2 {
            margin-bottom: 24px;
            color: #333;
        }

        .login-container input[type="text"],
        .login-container input[type="password"] {
            width: 100%;
            padding: 12px 16px;
            margin-bottom: 20px;
            border: 1px solid #ccc;
            border-radius: 8px;
            font-size: 16px;
            box-sizing: border-box;
        }

        .login-container button {
            width: 100%;
            padding: 12px;
            background-color: #2c7be5;
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        .login-container button:hover {
            background-color: #1a68d1;
        }

        .login-container .register-link {
            margin-top: 20px;
            font-size: 14px;
        }

        .login-container .register-link a {
            color: #2c7be5;
            text-decoration: none;
            font-weight: 600;
        }

        .logo {
            width: 60px;
            margin-bottom: 12px;
        }
    </style>
</head>
<body>

<div class="login-container">
    <img src="http://localhost/bobhygene/images/logo/logo.png" alt="BobHygiene" style="width: 140px; height: auto; margin-bottom: 20px;">
    <h2>Autentificare</h2>
    <form action="http://localhost/bobhygene/controllers/login_process.php" method="post">

        <input type="text" name="username" placeholder="Nume utilizator" required>
        <input type="password" name="password" placeholder="Parolă" required>
        <button type="submit">Conectează-te</button>
    </form>
    <div class="register-link">
        Nu ai cont? <a href="register.php">Înregistrează-te</a>
    </div>
</div>

</body>
</html>
