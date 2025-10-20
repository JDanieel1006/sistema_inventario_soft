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
    $required_fields = ['codigo_activo', 'tipo_activo', 'marca', 'modelo', 'estado', 'fecha_adquisicion', 'responsable_id', 'clasificacion_info', 'criticidad'];
    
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
    $codigo_activo        = isset($_POST['codigo_activo']) ? trim($_POST['codigo_activo']) : null;
    $tipo_activo          = isset($_POST['tipo_activo']) ? trim($_POST['tipo_activo']) : null;
    $marca                = isset($_POST['marca']) ? trim($_POST['marca']) : null;
    $modelo               = isset($_POST['modelo']) ? trim($_POST['modelo']) : null;
    $numero_serie         = !empty($_POST['numero_serie']) ? trim($_POST['numero_serie']) : null;
    $ubicacion_fisica     = !empty($_POST['ubicacion_fisica']) ? trim($_POST['ubicacion_fisica']) : null;
    $estado               = isset($_POST['estado']) ? trim($_POST['estado']) : null;
    $fecha_adquisicion    = isset($_POST['fecha_adquisicion']) ? trim($_POST['fecha_adquisicion']) : null;
    $fecha_fin_garantia   = !empty($_POST['fecha_fin_garantia']) ? trim($_POST['fecha_fin_garantia']) : null;
    $responsable_id       = isset($_POST['responsable_id']) ? trim($_POST['responsable_id']) : null;
    $clasificacion_info   = isset($_POST['clasificacion_info']) ? trim($_POST['clasificacion_info']) : null;
    $criticidad           = isset($_POST['criticidad']) ? trim($_POST['criticidad']) : null;
    $proveedor_id         = !empty($_POST['proveedor_id']) ? trim($_POST['proveedor_id']) : null;
    $costo                = !empty($_POST['costo']) ? trim($_POST['costo']) : null;
    $propietario          = !empty($_POST['propietario']) ? trim($_POST['propietario']) : null;
    $descripcion          = !empty($_POST['descripcion']) ? trim($_POST['descripcion']) : null;
    $fecha_ultima_revision= !empty($_POST['fecha_ultima_revision']) ? trim($_POST['fecha_ultima_revision']) : null;
    $proxima_revision     = !empty($_POST['proxima_revision']) ? trim($_POST['proxima_revision']) : null;

    // Preparar la consulta SQL
    $sql = "INSERT INTO Activos (codigo_activo, tipo_activo, marca, modelo, numero_serie, ubicacion_fisica, estado, fecha_adquisicion, fecha_fin_garantia, responsable_id, clasificacion_info, criticidad, proveedor_id, costo, propietario, descripcion, fecha_ultima_revision, proxima_revision)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

    $stmt = $conn->prepare($sql);
    
    if ($stmt === false) {
        echo json_encode([
            'success' => false,
            'message' => 'Error en la preparación de la consulta: ' . $conn->error
        ]);
        exit;
    }
    
    // Bind parameters
    $stmt->bind_param("ssssssssssssssssss", 
        $codigo_activo, 
        $tipo_activo, 
        $marca, 
        $modelo, 
        $numero_serie, 
        $ubicacion_fisica, 
        $estado, 
        $fecha_adquisicion, 
        $fecha_fin_garantia, 
        $responsable_id, 
        $clasificacion_info, 
        $criticidad, 
        $proveedor_id, 
        $costo, 
        $propietario, 
        $descripcion, 
        $fecha_ultima_revision, 
        $proxima_revision
    );

    if ($stmt->execute()) {
        echo json_encode([
            'success' => true,
            'message' => 'Activo registrado exitosamente'
        ]);
    } else {
        echo json_encode([
            'success' => false,
            'message' => 'Error al ejecutar la consulta: ' . $stmt->error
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