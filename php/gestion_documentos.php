<?php
session_start();
require_once 'check_auth.php';

// Verificar si el usuario tiene permisos de técnico o administrador
if (!isTecnicoOrAdmin()) {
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
        // Obtener datos de un documento específico
        $documento_id = $_GET['id'];
        
        $stmt = $conn->prepare("SELECT * FROM Documentos WHERE id = ?");
        $stmt->bind_param("i", $documento_id);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows == 1) {
            echo json_encode($result->fetch_assoc());
        } else {
            echo json_encode(['success' => false, 'message' => 'Documento no encontrado.']);
        }
        
        $stmt->close();
        break;
        
    case 'eliminar':
        // Eliminar un documento
        $documento_id = $_POST['id'];
        
        // Obtener la ruta del archivo para eliminarlo
        $stmt = $conn->prepare("SELECT archivo FROM Documentos WHERE id = ?");
        $stmt->bind_param("i", $documento_id);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows == 1) {
            $documento = $result->fetch_assoc();
            $archivo = $documento['archivo'];
            
            // Eliminar el archivo físico
            if (file_exists($archivo)) {
                unlink($archivo);
            }
        }
        
        $stmt->close();
        
        // Eliminar el registro de la base de datos
        $stmt = $conn->prepare("DELETE FROM Documentos WHERE id = ?");
        $stmt->bind_param("i", $documento_id);
        
        if ($stmt->execute()) {
            echo json_encode([
                'success' => true,
                'message' => 'Documento eliminado exitosamente.'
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