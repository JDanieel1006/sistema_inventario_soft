<?php
// Iniciar sesión si no está iniciada
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Configuración de sesión segura
ini_set('session.cookie_httponly', 1);
ini_set('session.use_only_cookies', 1);
ini_set('session.cookie_secure', 0); // Cambiar a 1 si usas HTTPS
ini_set('session.cookie_samesite', 'Strict');

// Verificar si el usuario está logueado
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    // Destruir cualquier sesión existente por seguridad
    session_unset();
    session_destroy();
    
    // Redirigir al login si no está autenticado
    header('Location: login.html');
    exit;
}

// Verificar si el usuario tiene rol de administrador para acciones críticas
function isAdmin() {
    return isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'Admin';
}

// Verificar si el usuario tiene rol de técnico o administrador
function isTecnicoOrAdmin() {
    return isset($_SESSION['user_role']) && ($_SESSION['user_role'] === 'Admin' || $_SESSION['user_role'] === 'Técnico');
}

// Verificar si el usuario tiene rol de auditor
function isAuditor() {
    return isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'Auditor';
}
?>