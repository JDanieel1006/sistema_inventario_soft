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
    $required_fields = ['activo_id', 'tipo_mantenimiento', 'descripcion', 'fecha_mantenimiento', 'tecnico_id'];
    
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
    $mantenimiento_id      = isset($_POST['mantenimiento_id']) ? $_POST['mantenimiento_id'] : null;
    $activo_id             = isset($_POST['activo_id']) ? $_POST['activo_id'] : null;
    $tipo_mantenimiento    = isset($_POST['tipo_mantenimiento']) ? $_POST['tipo_mantenimiento'] : null;
    $descripcion           = isset($_POST['descripcion']) ? $_POST['descripcion'] : null;
    $fecha_mantenimiento   = isset($_POST['fecha_mantenimiento']) ? $_POST['fecha_mantenimiento'] : null;
    $tecnico_id            = isset($_POST['tecnico_id']) ? $_POST['tecnico_id'] : null;
    $resultados            = isset($_POST['resultados']) ? $_POST['resultados'] : null;
    $proximo_mantenimiento = isset($_POST['proximo_mantenimiento']) ? $_POST['proximo_mantenimiento'] : null;

    if ($mantenimiento_id) {
        // Actualizar mantenimiento existente
        $stmt = $conn->prepare("UPDATE Mantenimientos SET activo_id=?, tipo_mantenimiento=?, descripcion=?, fecha_mantenimiento=?, tecnico_id=?, resultados=?, proximo_mantenimiento=? WHERE id=?");
        $stmt->bind_param("isssissi", $activo_id, $tipo_mantenimiento, $descripcion, $fecha_mantenimiento, $tecnico_id, $resultados, $proximo_mantenimiento, $mantenimiento_id);
    } else {
        // Crear nuevo mantenimiento
        $stmt = $conn->prepare("INSERT INTO Mantenimientos (activo_id, tipo_mantenimiento, descripcion, fecha_mantenimiento, tecnico_id, resultados, proximo_mantenimiento) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("isssiss", $activo_id, $tipo_mantenimiento, $descripcion, $fecha_mantenimiento, $tecnico_id, $resultados, $proximo_mantenimiento);
    }
    
    if ($stmt->execute()) {
        echo json_encode([
            'success' => true,
            'message' => $mantenimiento_id ? 'Mantenimiento actualizado exitosamente.' : 'Mantenimiento creado exitosamente.'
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