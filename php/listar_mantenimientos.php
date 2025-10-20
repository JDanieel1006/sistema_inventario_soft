<?php
include 'db.php';
require_once 'auth.php';
verificarAutenticacion();

$sql = "SELECT m.*, a.codigo_activo, a.marca, a.modelo, u.nombre as tecnico_nombre, u.apellido as tecnico_apellido 
        FROM Mantenimientos m 
        JOIN Activos a ON m.activo_id = a.id 
        JOIN Usuarios u ON m.tecnico_id = u.id 
        ORDER BY m.fecha_mantenimiento DESC";
$result = $conn->query($sql);

$mantenimientos = array();

if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $mantenimientos[] = $row;
    }
}

$conn->close();

// Devolver resultados en formato JSON
header('Content-Type: application/json');
echo json_encode($mantenimientos);
?>