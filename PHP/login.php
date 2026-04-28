<?php
session_start();
include("conexion.php");

$user = $_POST['erabiltzailea'];
$pass = $_POST['pasahitza'];

$sql = "SELECT k.pasahitza, k.Banatzailea_ID_Ba, b.izena 
        FROM Kontua k 
        JOIN Banatzailea b ON k.Banatzailea_ID_Ba = b.ID_Ba 
        WHERE k.erabiltzailea = ?";

$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $user);
$stmt->execute();
$result = $stmt->get_result();

if ($row = $result->fetch_assoc()) {
    if ($pass === $row['pasahitza']) {
        $_SESSION['erabiltzailea'] = $row['izena'];
        $_SESSION['id_banatzaile'] = $row['Banatzailea_ID_Ba'];
        header("Location: ../dashboard.php");
    } else {
        header("Location: ../index.html?error=1");
    }
} else {
    header("Location: ../index.html?error=1");
}
?>