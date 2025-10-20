<?php
include 'db.php';
require_once 'auth.php';
verificarAutenticacion();

$sql = "SELECT i.*, a.codigo_activo, a.marca, a.modelo, u.nombre as responsable_nombre, u.apellido as responsable_apellido 
        FROM Incidentes i 
        LEFT JOIN Activos a ON i.activo_id = a.id 
        LEFT JOIN Usuarios u ON i.responsable_id = u.id 
        ORDER BY i.fecha_incidente DESC";
$result = $conn->query($sql);

$incidentes = array();

if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $incidentes[] = $row;
    }
}

$conn->close();

// Devolver resultados en formato JSON
header('Content-Type: application/json');
echo json_encode($incidentes);
?>