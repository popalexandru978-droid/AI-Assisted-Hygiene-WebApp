<?php
include('../config/baseConnecting.php');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $token = mysqli_real_escape_string($conn, $_POST['token']);
    $new_password = password_hash($_POST['new_password'], PASSWORD_BCRYPT);
    
    // Verifică dacă token-ul este valid
    $query = "SELECT id FROM users WHERE reset_token = ?";
    $stmt = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt, 's', $token);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    
    if (mysqli_num_rows($result) > 0) {
        // Resetează parola și elimină token-ul
        $query = "UPDATE users SET password = ?, reset_token = NULL WHERE reset_token = ?";
        $stmt = mysqli_prepare($conn, $query);
        mysqli_stmt_bind_param($stmt, 'ss', $new_password, $token);
        mysqli_stmt_execute($stmt);
        
        echo "<script>alert('Password updated successfully. Please log in.'); window.location.href='login.php';</script>";
    } else {
        echo "<script>alert('Invalid or expired token.'); window.location.href='forgot_password.php';</script>";
    }
}
?>
