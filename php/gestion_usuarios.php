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

$action = isset($_POST['action']) ? $_POST['action'] : (isset($_GET['action']) ? $_GET['action'] : '');

switch ($action) {
    case 'listar':
        // Listar todos los usuarios
        $sql = "SELECT id, nombre, apellido, email, departamento, rol, DATE_FORMAT(ultimo_acceso, '%d/%m/%Y %H:%i') as ultimo_acceso FROM Usuarios ORDER BY id";
        $result = $conn->query($sql);
        
        $usuarios = [];
        if ($result->num_rows > 0) {
            while($row = $result->fetch_assoc()) {
                $usuarios[] = $row;
            }
        }
        
        echo json_encode($usuarios);
        break;
        
    case 'guardar':
        // Guardar o actualizar usuario
        $usuario_id   = isset($_POST['usuario_id']) ? $_POST['usuario_id'] : null;
        $nombre       = isset($_POST['nombre']) ? $_POST['nombre'] : null;
        $apellido     = isset($_POST['apellido']) ? $_POST['apellido'] : null;
        $email        = isset($_POST['email']) ? $_POST['email'] : null;
        $departamento = isset($_POST['departamento']) ? $_POST['departamento'] : null;
        $rol          = isset($_POST['rol']) ? $_POST['rol'] : null;
        $password     = isset($_POST['password']) ? $_POST['password'] : '';
        
        if ($usuario_id) {
            // Actualizar usuario existente
            if (!empty($password)) {
                // Actualizar incluyendo contraseña
                $password_hash = password_hash($password, PASSWORD_DEFAULT);
                $stmt = $conn->prepare("UPDATE Usuarios SET nombre=?, apellido=?, email=?, departamento=?, rol=?, password_hash=? WHERE id=?");
                $stmt->bind_param("ssssssi", $nombre, $apellido, $email, $departamento, $rol, $password_hash, $usuario_id);
            } else {
                // Actualizar sin cambiar contraseña
                $stmt = $conn->prepare("UPDATE Usuarios SET nombre=?, apellido=?, email=?, departamento=?, rol=? WHERE id=?");
                $stmt->bind_param("sssssi", $nombre, $apellido, $email, $departamento, $rol, $usuario_id);
            }
        } else {
            // Crear nuevo usuario
            if (empty($password)) {
                echo json_encode([
                    'success' => false,
                    'message' => 'La contraseña es obligatoria para nuevos usuarios.'
                ]);
                exit;
            }
            
            $password_hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $conn->prepare("INSERT INTO Usuarios (nombre, apellido, email, departamento, rol, password_hash) VALUES (?, ?, ?, ?, ?, ?)");
            $stmt->bind_param("ssssss", $nombre, $apellido, $email, $departamento, $rol, $password_hash);
        }
        
        if ($stmt->execute()) {
            echo json_encode([
                'success' => true,
                'message' => $usuario_id ? 'Usuario actualizado exitosamente.' : 'Usuario creado exitosamente.'
            ]);
        } else {
            echo json_encode([
                'success' => false,
                'message' => 'Error: ' . $conn->error
            ]);
        }
        
        $stmt->close();
        break;
        
    case 'obtener':
        // Obtener datos de un usuario específico
        $usuario_id = $_GET['id'];
        
        $stmt = $conn->prepare("SELECT id, nombre, apellido, email, departamento, rol FROM Usuarios WHERE id = ?");
        $stmt->bind_param("i", $usuario_id);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows == 1) {
            echo json_encode($result->fetch_assoc());
        } else {
            echo json_encode(['success' => false, 'message' => 'Usuario no encontrado.']);
        }
        
        $stmt->close();
        break;
        
    case 'eliminar':
        // Eliminar un usuario
        $usuario_id = $_POST['id'];
        
        // No permitir eliminar al usuario actual
        if ($usuario_id == $_SESSION['user_id']) {
            echo json_encode([
                'success' => false,
                'message' => 'No puedes eliminar tu propio usuario.'
            ]);
            exit;
        }
        
        $stmt = $conn->prepare("DELETE FROM Usuarios WHERE id = ?");
        $stmt->bind_param("i", $usuario_id);
        
        if ($stmt->execute()) {
            echo json_encode([
                'success' => true,
                'message' => 'Usuario eliminado exitosamente.'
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