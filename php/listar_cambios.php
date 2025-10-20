<?php
include 'db.php';
require_once 'auth.php';
verificarAutenticacion();

$sql = "SELECT c.*, 
       ac.codigo_activo, ac.marca, ac.modelo, 
       s.nombre  AS solicitante_nombre, 
       s.apellido AS solicitante_apellido,
       ap.nombre AS aprobador_nombre, 
       ap.apellido AS aprobador_apellido,
       i.nombre  AS implementador_nombre, 
       i.apellido AS implementador_apellido
    FROM Cambios c 
    JOIN Activos ac         ON c.activo_id = ac.id 
    JOIN Usuarios s         ON c.solicitante_id = s.id 
    LEFT JOIN Usuarios ap   ON c.aprobador_id = ap.id 
    LEFT JOIN Usuarios i    ON c.implementador_id = i.id 
    ORDER BY c.fecha_solicitud DESC;";
$result = $conn->query($sql);

$cambios = array();

if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $cambios[] = $row;
    }
}

$conn->close();

// Devolver resultados en formato JSON
header('Content-Type: application/json');
echo json_encode($cambios);
?>