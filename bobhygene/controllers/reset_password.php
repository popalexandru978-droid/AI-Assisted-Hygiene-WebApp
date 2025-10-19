<?php
include(__DIR__ . '/../config/baseConnecting.php');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = mysqli_real_escape_string($conn, $_POST['email']);

    // Verifică dacă email-ul există în baza de date
    $query = "SELECT id FROM users WHERE email = ?";
    $stmt = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt, 's', $email);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    if (mysqli_num_rows($result) > 0) {
        // Generează un token de resetare
        $token = bin2hex(random_bytes(32));

        // Stochează token-ul în baza de date
        $query = "UPDATE users SET reset_token = ? WHERE email = ?";
        $stmt = mysqli_prepare($conn, $query);
        mysqli_stmt_bind_param($stmt, 'ss', $token, $email);
        mysqli_stmt_execute($stmt);

        // Trimite email cu link-ul de resetare a parolei
        $reset_link = "http://localhost/bobhygene/views/reset_password_form.php?token=$token";
        mail($email, "Reset Password", "Click here to reset your password: $reset_link");

        echo "<script>alert('An email has been sent with instructions to reset your password.'); window.location.href='/bobhygene/views/login.php';</script>";
    } else {
        echo "<script>alert('Email not found.'); window.location.href='/bobhygene/views/forgot_password.php';</script>";
    }
}
?>
