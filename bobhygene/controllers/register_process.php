echo '<pre>';
print_r($_POST);
exit;

<?php
session_start();
include(__DIR__ . '/../config/baseConnecting.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    // AI Assistance
    $ai_assist = isset($_POST['ai_assist']) ? 1 : 0;
    $household_type = $ai_assist ? ($_POST['household_type'] ?? NULL) : NULL;

    // Câmpuri personalizate
    $men = $women = $children = $teens = NULL;
    if ($ai_assist && $household_type === 'personalizat') {
        $men = isset($_POST['men']) ? (int) $_POST['men'] : 0;
        $women = isset($_POST['women']) ? (int) $_POST['women'] : 0;
        $children = isset($_POST['children']) ? (int) $_POST['children'] : 0;
        $teens = isset($_POST['teens']) ? (int) $_POST['teens'] : 0;
    }

    // Verificăm dacă userul există deja
    $check = mysqli_query($conn, "SELECT * FROM users WHERE username = '$username' OR email = '$email'");
    if (mysqli_num_rows($check) > 0) {
        echo "<script>alert('Username sau email deja există!'); window.location.href='/bobhygene/views/register.php';</script>";
        exit;
    }

    // Inserare în baza de date
    $stmt = mysqli_prepare($conn, "INSERT INTO users (username, email, password, ai_assist, household_type, men, women, children, teens) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
    mysqli_stmt_bind_param($stmt, 'sssissiii', $username, $email, $password, $ai_assist, $household_type, $men, $women, $children, $teens);
    mysqli_stmt_execute($stmt);

    echo "<script>alert('Înregistrare reușită! Te poți autentifica acum.'); window.location.href='/bobhygene/views/login.php';</script>";
    exit;
} else {
    header('Location: /bobhygene/index.php');
    exit;
}
?>
