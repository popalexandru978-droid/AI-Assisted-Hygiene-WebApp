<?php
// Configurarea conexiunii la baza de date
$servername = "localhost"; // Serverul MySQL (în XAMPP este localhost)
$username = "root";        // Utilizatorul MySQL (implicit, este root în XAMPP)
$password = "";            // Parola (în XAMPP, este de obicei goală)
$dbname = "produse_igiena1"; // Numele bazei de date actualizat

// Crearea conexiunii
$conn = mysqli_connect($servername, $username, $password, $dbname);

// Verifică conexiunea
if (!$conn) {
    die("Conexiunea a eșuat: " . mysqli_connect_error());
}

// Setează encoding-ul la utf8
mysqli_set_charset($conn, "utf8");
?>
