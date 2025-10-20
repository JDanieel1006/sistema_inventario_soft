<?php
include 'db.php';
require_once 'auth.php';
verificarAutenticacion();

$sql = "SELECT a.*, u.nombre as responsable_nombre, u.apellido as responsable_apellido, p.nombre as proveedor_nombre 
        FROM Activos a 
        LEFT JOIN Usuarios u ON a.responsable_id = u.id 
        LEFT JOIN Proveedores p ON a.proveedor_id = p.id 
        ORDER BY a.id DESC";
$result = $conn->query($sql);

$activos = array();

if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $activos[] = $row;
    }
}

$conn->close();

// Devolver resultados en formato JSON
header('Content-Type: application/json');
echo json_encode($activos);
?>