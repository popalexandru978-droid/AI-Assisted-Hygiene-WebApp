<?php
// Activează afișarea erorilor
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Calea completă către python.exe
$python = "C:\\Users\\popal\\AppData\\Local\\Programs\\Python\\Python313\\python.exe";
$cmd = "\"$python\" ai/ai_predictor.py 2>&1";
$output = shell_exec($cmd);

// Afișează comanda și rezultatul
echo "<strong>Comandă:</strong><br>$cmd<br><br>";
echo "<strong>Output:</strong><pre>$output</pre>";
?>
