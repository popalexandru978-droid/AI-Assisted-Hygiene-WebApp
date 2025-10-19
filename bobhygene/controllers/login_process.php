<?php
include('../config/baseConnecting.php');

$username = mysqli_real_escape_string($conn, $_POST['username']);
$password = $_POST['password'];

$query = "SELECT * FROM users WHERE username = '$username' OR email = '$username'";
$result = mysqli_query($conn, $query);

if (mysqli_num_rows($result) > 0) {
    $user = mysqli_fetch_assoc($result);
    if (password_verify($password, $user['password'])) {
        // ✅ Login reușit
        session_start();
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['role'] = $user['role']; // 🔥 Aici salvăm rolul (admin / user)

        header("Location: /bobhygene/index.php"); // ✅ corect

        exit;
    } else {
        echo "Invalid password.";
    }
} else {
    echo "User not found.";
}
?>
