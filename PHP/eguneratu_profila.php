<?php
session_start();
include("conexion.php");

if (!isset($_SESSION['id_banatzaile'])) { exit(); }

$id_ba = $_SESSION['id_banatzaile'];
$nuevo_u = $_POST['nuevo_user'];
$nuevo_p = $_POST['nuevo_pass'];

// Segurtasun extra: Ez utzi hutsik bidaltzen
if(empty($nuevo_u) || empty($nuevo_p)) {
    header("Location: ../konfigurazioa.php?error=empty");
    exit();
}

// 1. Kontua eguneratu
$sql = "UPDATE Kontua SET erabiltzaile = ?, pasahitza = ? WHERE Banatzailea_ID_Ba = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ssi", $nuevo_u, $nuevo_p, $id_ba);

if($stmt->execute()){
    // 2. Banatzailearen izena ere aldatu (Header-ean ondo ikusteko)
    $sql2 = "UPDATE Banatzailea SET izena = ? WHERE ID_Ba = ?";
    $stmt2 = $conn->prepare($sql2);
    $stmt2->bind_param("si", $nuevo_u, $id_ba);
    $stmt2->execute();

    // 3. Saioa berritu
    $_SESSION['erabiltzailea'] = $nuevo_u;
    
    header("Location: ../dashboard.php?config=success");
} else {
    echo "Errorea: " . $conn->error;
}