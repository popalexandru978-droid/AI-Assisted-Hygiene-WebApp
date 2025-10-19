<?php
session_start();
session_unset();     // elimină toate variabilele din sesiune
session_destroy();   // distruge sesiunea curentă
header('Location: index.php');
exit;
?>
