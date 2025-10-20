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
    $required_fields = ['activo_id', 'tipo_cambio', 'descripcion', 'fecha_solicitud', 'solicitante_id', 'estado'];
    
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
    $cambio_id            = isset($_POST['cambio_id']) ? $_POST['cambio_id'] : null;
    $activo_id            = isset($_POST['activo_id']) ? $_POST['activo_id'] : null;
    $tipo_cambio          = isset($_POST['tipo_cambio']) ? $_POST['tipo_cambio'] : null;
    $descripcion          = isset($_POST['descripcion']) ? $_POST['descripcion'] : null;
    $fecha_solicitud      = isset($_POST['fecha_solicitud']) ? $_POST['fecha_solicitud'] : null;
    $fecha_aprobacion     = !empty($_POST['fecha_aprobacion']) ? $_POST['fecha_aprobacion'] : null;
    $fecha_implementacion = !empty($_POST['fecha_implementacion']) ? $_POST['fecha_implementacion'] : null;
    $solicitante_id       = isset($_POST['solicitante_id']) ? $_POST['solicitante_id'] : null;
    $aprobador_id         = !empty($_POST['aprobador_id']) ? $_POST['aprobador_id'] : null;
    $implementador_id     = !empty($_POST['implementador_id']) ? $_POST['implementador_id'] : null;
    $resultado            = !empty($_POST['resultado']) ? $_POST['resultado'] : null;
    $estado               = isset($_POST['estado']) ? $_POST['estado'] : null;


    if ($cambio_id) {
        // Actualizar cambio existente
        $stmt = $conn->prepare("UPDATE Cambios SET activo_id=?, tipo_cambio=?, descripcion=?, fecha_solicitud=?, fecha_aprobacion=?, fecha_implementacion=?, solicitante_id=?, aprobador_id=?, implementador_id=?, resultado=?, estado=? WHERE id=?");
        $stmt->bind_param("issssiiiissi", $activo_id, $tipo_cambio, $descripcion, $fecha_solicitud, $fecha_aprobacion, $fecha_implementacion, $solicitante_id, $aprobador_id, $implementador_id, $resultado, $estado, $cambio_id);
    } else {
        // Crear nuevo cambio
        $stmt = $conn->prepare("INSERT INTO Cambios (activo_id, tipo_cambio, descripcion, fecha_solicitud, fecha_aprobacion, fecha_implementacion, solicitante_id, aprobador_id, implementador_id, resultado, estado) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("issssiiiiss", $activo_id, $tipo_cambio, $descripcion, $fecha_solicitud, $fecha_aprobacion, $fecha_implementacion, $solicitante_id, $aprobador_id, $implementador_id, $resultado, $estado);
    }
    
    if ($stmt->execute()) {
        echo json_encode([
            'success' => true,
            'message' => $cambio_id ? 'Cambio actualizado exitosamente.' : 'Cambio creado exitosamente.'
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