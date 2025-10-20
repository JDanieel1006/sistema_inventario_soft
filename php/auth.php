<?php
// Verificar si el usuario está autenticado
function verificarAutenticacion() {
    // Iniciar sesión si no está iniciada
    if (session_status() == PHP_SESSION_NONE) {
        session_start();
    }
    
    // Verificar si el usuario está logueado
    if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
        // Redirigir al login si no está autenticado
        header('Location: ../login.html');
        exit;
    }
    
    // Verificar IP y User Agent para prevenir secuestro de sesión
    if (isset($_SESSION['ip_address']) && $_SESSION['ip_address'] !== $_SERVER['REMOTE_ADDR']) {
        // IP diferente, posible secuestro de sesión
        session_unset();
        session_destroy();
        header('Location: ../login.html');
        exit;
    }

    if (isset($_SESSION['user_agent']) && $_SESSION['user_agent'] !== $_SERVER['HTTP_USER_AGENT']) {
        // User Agent diferente, posible secuestro de sesión
        session_unset();
        session_destroy();
        header('Location: ../login.html');
        exit;
    }
}
?>