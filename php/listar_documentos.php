<?php
include 'db.php';
require_once 'auth.php';
verificarAutenticacion();

$sql = "SELECT d.*, a.codigo_activo, a.marca, a.modelo 
        FROM Documentos d 
        LEFT JOIN Activos a ON d.activo_id = a.id 
        ORDER BY d.fecha_emision DESC";
$result = $conn->query($sql);

$documentos = array();

if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $documentos[] = $row;
    }
}

$conn->close();

// Devolver resultados en formato JSON
header('Content-Type: application/json');
echo json_encode($documentos);
?>