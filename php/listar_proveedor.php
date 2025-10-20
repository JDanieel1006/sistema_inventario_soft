<?php
include 'db.php';
require_once 'auth.php';
verificarAutenticacion();

$sql = "SELECT * FROM Proveedores ORDER BY id DESC";
$result = $conn->query($sql);

$proveedores = array();

if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $proveedores[] = $row;
    }
}

$conn->close();

// Devolver resultados en formato JSON
header('Content-Type: application/json');
echo json_encode($proveedores);
?>