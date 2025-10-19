<?php
$mysqli = new mysqli("localhost", "root", "", "produse_igiena1");

if ($mysqli->connect_error) {
    die("Eroare conectare: " . $mysqli->connect_error);
}

$imagini = [
    1 => 'periuta_softcare.jpg',
    2 => 'sampon_natural_clear.jpg',
    3 => 'sapun_antibacterian_derm.jpg',
    4 => 'periuta_electrica_proclean.jpg'
];

$stmt = $mysqli->prepare("UPDATE products SET image = ? WHERE id = ?");

foreach ($imagini as $id => $fisier) {
    $cale = "images/produse/" . $fisier;
    $stmt->bind_param("si", $cale, $id);
    $stmt->execute();
    echo "✔️ Produs ID $id -> $cale<br>";
}

$stmt->close();
$mysqli->close();

echo "<br><strong>✅ Imaginile au fost asignate corect celor 4 produse.</strong>";
?>
