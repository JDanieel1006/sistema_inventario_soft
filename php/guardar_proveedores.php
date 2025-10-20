<?php
session_start();
require_once 'check_auth.php';
require_once 'auth.php';
verificarAutenticacion();

// Verificar si el usuario tiene permisos de administrador
if (!isAdmin()) {
    echo json_encode([
        'success' => false,
        'message' => 'No tienes permisos para realizar esta acción.'
    ]);
    exit;
}

include 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Verificar que se recibieron los datos requeridos
    $required_fields = ['nombre', 'tipo_servicio'];
    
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
    $proveedor_id     = isset($_POST['id']) ? $_POST['id'] : null;
    $nombre           = isset($_POST['nombre']) ? $_POST['nombre'] : null;
    $contacto         = isset($_POST['contacto']) ? $_POST['contacto'] : null;
    $telefono         = isset($_POST['telefono']) ? $_POST['telefono'] : null;
    $email            = isset($_POST['email']) ? $_POST['email'] : null;
    $direccion        = isset($_POST['direccion']) ? $_POST['direccion'] : null;
    $tipo_servicio    = isset($_POST['tipo_servicio']) ? $_POST['tipo_servicio'] : null;
    $certificaciones  = isset($_POST['certificaciones']) ? $_POST['certificaciones'] : null;
    $contrato_vigente = isset($_POST['contrato_vigente']) ? 1 : 0;

    if ($proveedor_id) {
        // Actualizar proveedor existente
        $stmt = $conn->prepare("UPDATE Proveedores SET nombre=?, contacto=?, telefono=?, email=?, direccion=?, tipo_servicio=?, certificaciones=?, contrato_vigente=? WHERE id=?");
        $stmt->bind_param("ssssssssi", $nombre, $contacto, $telefono, $email, $direccion, $tipo_servicio, $certificaciones, $contrato_vigente, $proveedor_id);
    } else {
        // Crear nuevo proveedor
        $stmt = $conn->prepare("INSERT INTO Proveedores (nombre, contacto, telefono, email, direccion, tipo_servicio, certificaciones, contrato_vigente) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("sssssssi", $nombre, $contacto, $telefono, $email, $direccion, $tipo_servicio, $certificaciones, $contrato_vigente);
    }
    
    if ($stmt->execute()) {
        echo json_encode([
            'success' => true,
            'message' => $proveedor_id ? 'Proveedor actualizado exitosamente.' : 'Proveedor creado exitosamente.'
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