<?php
session_start();

// Tyhjennetään kaikki session muuttujat
$_SESSION = [];

// Tuhoaa session kokonaan
session_destroy();

// Ohjataan takaisin etusivulle
header("Location: index.php");
exit;
