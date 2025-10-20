<?php
session_start();
require_once 'check_auth.php';
require_once 'auth.php';
verificarAutenticacion();

// Verificar si el usuario tiene permisos de técnico o administrador
if (!isTecnicoOrAdmin()) {
    echo json_encode([
        'success' => false,
        'message' => 'No tienes permisos para realizar esta acción.'
    ]);
    exit;
}

include 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Verificar que se recibieron los datos requeridos
    $required_fields = ['tipo_incidente', 'descripcion', 'fecha_incidente', 'estado', 'impacto'];
    
    foreach ($required_fields as $field) {
        if (!isset($_POST[$field]) || empty($_POST[$field])) {
            echo json_encode([
                'success' => false,
                'message' => "El campo '{$field}' es obligatorio."
            ]);
            exit;
        }
    }
    
    // Recibir datos del formulario
    $incidente_id      = isset($_POST['incidente_id']) ? $_POST['incidente_id'] : null;
    $activo_id         = !empty($_POST['activo_id']) ? $_POST['activo_id'] : null;
    $tipo_incidente    = isset($_POST['tipo_incidente']) ? $_POST['tipo_incidente'] : null;
    $descripcion       = isset($_POST['descripcion']) ? $_POST['descripcion'] : null;
    $fecha_incidente   = isset($_POST['fecha_incidente']) ? $_POST['fecha_incidente'] : null;
    $fecha_deteccion   = isset($_POST['fecha_deteccion']) ? $_POST['fecha_deteccion'] : null;
    $estado            = isset($_POST['estado']) ? $_POST['estado'] : null;
    $impacto           = isset($_POST['impacto']) ? $_POST['impacto'] : null;
    $acciones_tomadas  = isset($_POST['acciones_tomadas']) ? $_POST['acciones_tomadas'] : null;
    $responsable_id    = !empty($_POST['responsable_id']) ? $_POST['responsable_id'] : null;
    $fecha_resolucion  = isset($_POST['fecha_resolucion']) ? $_POST['fecha_resolucion'] : null;

    if ($incidente_id) {
        // Actualizar incidente existente
        $stmt = $conn->prepare("UPDATE Incidentes SET activo_id=?, tipo_incidente=?, descripcion=?, fecha_incidente=?, fecha_deteccion=?, estado=?, impacto=?, acciones_tomadas=?, responsable_id=?, fecha_resolucion=? WHERE id=?");
        $stmt->bind_param("isssssssssi", $activo_id, $tipo_incidente, $descripcion, $fecha_incidente, $fecha_deteccion, $estado, $impacto, $acciones_tomadas, $responsable_id, $fecha_resolucion, $incidente_id);
    } else {
        // Crear nuevo incidente
        $stmt = $conn->prepare("INSERT INTO Incidentes (activo_id, tipo_incidente, descripcion, fecha_incidente, fecha_deteccion, estado, impacto, acciones_tomadas, responsable_id, fecha_resolucion) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("issssssssi", $activo_id, $tipo_incidente, $descripcion, $fecha_incidente, $fecha_deteccion, $estado, $impacto, $acciones_tomadas, $responsable_id, $fecha_resolucion);
    }
    
    if ($stmt->execute()) {
        echo json_encode([
            'success' => true,
            'message' => $incidente_id ? 'Incidente actualizado exitosamente.' : 'Incidente creado exitosamente.'
        ]);
    } else {
        echo json_encode([
            'success' => false,
            'message' => 'Error: ' . $conn->error
        ]);
    }
    
    $stmt->close();
    $conn->close();
} else {
    echo json_encode([
        'success' => false,
        'message' => 'Método no permitido.'
    ]);
}
?>