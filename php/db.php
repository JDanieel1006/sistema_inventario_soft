<?php
$servername = "localhost";
$username = "root";
$password = "Programador97";
$dbname = "inventario_centro_computo";

// Crear conexión
$conn = new mysqli($servername, $username, $password, $dbname);

// Verificar conexión
if ($conn->connect_error) {
    die("Conexión fallida: " . $conn->connect_error);
}

// Establecer charset
$conn->set_charset("utf8mb4");
?>