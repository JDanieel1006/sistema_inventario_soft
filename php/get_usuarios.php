<?php
include 'db.php';
require_once 'auth.php';
verificarAutenticacion();

$sql = "SELECT id, nombre, apellido FROM Usuarios WHERE rol IN ('Admin', 'Técnico')";
$result = $conn->query($sql);

$usuarios = array();

if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $usuarios[] = $row;
    }
}

$conn->close();

// Devolver resultados en formato JSON
header('Content-Type: application/json');
echo json_encode($usuarios);
?>