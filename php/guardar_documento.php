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
    $required_fields = ['tipo_documento', 'titulo', 'fecha_emision'];
    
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
    $documento_id      = isset($_POST['documento_id']) ? $_POST['documento_id'] : null;
    $activo_id         = !empty($_POST['activo_id']) ? $_POST['activo_id'] : null;
    $tipo_documento    = isset($_POST['tipo_documento']) ? $_POST['tipo_documento'] : null;
    $titulo            = isset($_POST['titulo']) ? $_POST['titulo'] : null;
    $descripcion       = isset($_POST['descripcion']) ? $_POST['descripcion'] : null;
    $fecha_emision     = isset($_POST['fecha_emision']) ? $_POST['fecha_emision'] : null;
    $fecha_vencimiento = !empty($_POST['fecha_vencimiento']) ? $_POST['fecha_vencimiento'] : null;
    $version           = !empty($_POST['version']) ? $_POST['version'] : null;

    
    // Manejo de archivo subido
    $archivo = '';
    if (isset($_FILES['archivo']) && $_FILES['archivo']['error'] == 0) {
        $targetDir = "php/uploads/";
        if (!file_exists($targetDir)) {
            mkdir($targetDir, 0777, true);
        }
        
        $fileName = basename($_FILES["archivo"]["name"]);
        $targetFilePath = $targetDir . time() . '_' . $fileName;
        $fileType = pathinfo($targetFilePath, PATHINFO_EXTENSION);
        
        // Permitir ciertos formatos de archivo
        $allowTypes = array('jpg', 'png', 'jpeg', 'gif', 'pdf', 'doc', 'docx', 'xls', 'xlsx', 'ppt', 'pptx', 'txt');
        if (in_array($fileType, $allowTypes)) {
            if (move_uploaded_file($_FILES["archivo"]["tmp_name"], $targetFilePath)) {
                $archivo = $targetFilePath;
            } else {
                echo json_encode([
                    'success' => false,
                    'message' => 'Error al subir el archivo.'
                ]);
                exit;
            }
        } else {
            echo json_encode([
                'success' => false,
                'message' => 'Tipo de archivo no permitido.'
            ]);
            exit;
        }
    } elseif ($documento_id) {
        // Si se está editando y no se sube un nuevo archivo, mantener el actual
        $stmt = $conn->prepare("SELECT archivo FROM Documentos WHERE id = ?");
        $stmt->bind_param("i", $documento_id);
        $stmt->execute();
        $result = $stmt->get_result();
        if ($result->num_rows == 1) {
            $row = $result->fetch_assoc();
            $archivo = $row['archivo'];
        }
        $stmt->close();
    }

    if ($documento_id) {
        // Actualizar documento existente
        $stmt = $conn->prepare("UPDATE Documentos SET activo_id=?, tipo_documento=?, titulo=?, descripcion=?, fecha_emision=?, fecha_vencimiento=?, archivo=?, version=? WHERE id=?");
        $stmt->bind_param("isssssssi", $activo_id, $tipo_documento, $titulo, $descripcion, $fecha_emision, $fecha_vencimiento, $archivo, $version, $documento_id);
    } else {
        // Crear nuevo documento
        if (empty($archivo)) {
            echo json_encode([
                'success' => false,
                'message' => 'Debe subir un archivo.'
            ]);
            exit;
        }
        
        $stmt = $conn->prepare("INSERT INTO Documentos (activo_id, tipo_documento, titulo, descripcion, fecha_emision, fecha_vencimiento, archivo, version) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("isssssss", $activo_id, $tipo_documento, $titulo, $descripcion, $fecha_emision, $fecha_vencimiento, $archivo, $version);
    }
    
    if ($stmt->execute()) {
        echo json_encode([
            'success' => true,
            'message' => $documento_id ? 'Documento actualizado exitosamente.' : 'Documento creado exitosamente.'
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