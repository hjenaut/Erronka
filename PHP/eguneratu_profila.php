<?php
session_start();
include("conexion.php");

if (!isset($_SESSION['id_banatzaile'])) { 
    header("Location: ../index.html");
    exit(); 
}

$id_ba = $_SESSION['id_banatzaile'];

$nuevo_u = $_POST['erabiltzaile_berria']; 
$nuevo_p = $_POST['pasahitz_berria'];

if(empty($nuevo_u) || empty($nuevo_p)) {
    header("Location: ../konfigurazioa.php?error=empty");
    exit();
}

$sql = "UPDATE Kontua SET erabiltzailea = ?, pasahitza = ? WHERE Banatzailea_ID_Ba = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ssi", $nuevo_u, $nuevo_p, $id_ba);

if($stmt->execute()){
    $sql2 = "UPDATE Banatzailea SET izena = ? WHERE ID_Ba = ?";
    $stmt2 = $conn->prepare($sql2);
    $stmt2->bind_param("si", $nuevo_u, $id_ba);
    $stmt2->execute();

    $_SESSION['erabiltzailea'] = $nuevo_u;
    
    header("Location: ../dashboard.php?config=success");
} else {
    header("Location: ../konfigurazioa.php?error=db&msg=" . urlencode($conn->error));
}

$stmt->close();
$conn->close();
?>