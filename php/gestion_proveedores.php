<?php
session_start();
require_once 'check_auth.php';

// Verificar si el usuario tiene permisos de administrador
if (!isAdmin()) {
    echo json_encode([
        'success' => false,
        'message' => 'No tienes permisos para realizar esta acción.'
    ]);
    exit;
}

include 'db.php';

$action = isset($_POST['action']) ? $_POST['action'] : (isset($_GET['action']) ? $_GET['action'] : '');

switch ($action) {
    case 'obtener':
        // Obtener datos de un proveedor específico
        $proveedor_id = $_GET['id'];
        
        $stmt = $conn->prepare("SELECT * FROM Proveedores WHERE id = ?");
        $stmt->bind_param("i", $proveedor_id);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows == 1) {
            echo json_encode($result->fetch_assoc());
        } else {
            echo json_encode(['success' => false, 'message' => 'Proveedor no encontrado.']);
        }
        
        $stmt->close();
        break;
        
    case 'eliminar':
        // Eliminar un proveedor
        $proveedor_id = $_POST['id'];
        
        $stmt = $conn->prepare("DELETE FROM Proveedores WHERE id = ?");
        $stmt->bind_param("i", $proveedor_id);
        
        if ($stmt->execute()) {
            echo json_encode([
                'success' => true,
                'message' => 'Proveedor eliminado exitosamente.'
            ]);
        } else {
            echo json_encode([
                'success' => false,
                'message' => 'Error: ' . $conn->error
            ]);
        }
        
        $stmt->close();
        break;
        
    default:
        echo json_encode([
            'success' => false,
            'message' => 'Acción no válida.'
        ]);
        break;
}

$conn->close();
?>