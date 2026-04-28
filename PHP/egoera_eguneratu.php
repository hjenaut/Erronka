<?php
include("conexion.php");

$id_entrega = $_POST['id_entrega'];
$nuevo_egoera = $_POST['nuevo_estado'];
$mezua = !empty($_POST['mezua']) ? $_POST['mezua'] : NULL;

$sql = "UPDATE Entrega SET egoera = ?, mezua = ? WHERE ID_E = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ssi", $nuevo_egoera, $mezua, $id_entrega);

if ($stmt->execute()) {
    header("Location: ../dashboard.php?seccion=entregak");
} else {
    echo "Errorea: " . $conn->error;
}
?>