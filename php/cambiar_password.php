<?php
session_start();
require_once 'check_auth.php';


// Verificar si el usuario tiene permisos de administrador o está cambiando su propia contraseña
if (!isAdmin() && (!isset($_POST['usuario_id']) || $_POST['usuario_id'] != $_SESSION['user_id'])) {
    echo json_encode([
        'success' => false,
        'message' => 'No tienes permisos para realizar esta acción.'
    ]);
    exit;
}

include 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $usuario_id = $_POST['usuario_id'];
    $nueva_password = $_POST['nueva_password'];
    
    // Validar contraseña
    if (empty($nueva_password) || strlen($nueva_password) < 6) {
        echo json_encode([
            'success' => false,
            'message' => 'La contraseña debe tener al menos 6 caracteres.'
        ]);
        exit;
    }
    
    // Hashear contraseña
    $password_hash = password_hash($nueva_password, PASSWORD_DEFAULT);
    
    // Actualizar contraseña
    $stmt = $conn->prepare("UPDATE Usuarios SET password_hash = ? WHERE id = ?");
    $stmt->bind_param("si", $password_hash, $usuario_id);
    
    if ($stmt->execute()) {
        echo json_encode([
            'success' => true,
            'message' => 'Contraseña actualizada exitosamente.'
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