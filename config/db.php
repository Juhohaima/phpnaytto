<?php
// Tietokantayhteys MySQLi:llä
$host = "localhost";
$dbname = "musiikkitapahtuma";
$username = "root";
$password = "";

// Luodaan yhteys
$conn = mysqli_connect($host, $username, $password, $dbname);

// Tarkistetaan yhteys
if (!$conn) {
    die("Tietokantayhteys epäonnistui: " . mysqli_connect_error());
}
