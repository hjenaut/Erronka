<?php
// Konexio datuak
$host = "localhost";
$user = "root";
$pass = "mysql";
$db   = "pakag_db";

$conn = new mysqli($host, $user, $pass, $db);

// Konexioa egiaztatu
if ($conn->connect_error) {
    die("Errorea konexioan: " . $conn->connect_error);
}
?>