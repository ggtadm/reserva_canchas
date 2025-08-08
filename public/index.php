<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$basePath = __DIR__ . '/../views/';

if (isset($_SESSION['usuario']) && isset($_SESSION['rol'])) {
    if ($_SESSION['rol'] === 'admin') {
        require_once $basePath . 'dashboard_admin.php';
    } else {
        require_once $basePath . 'dashboard_cliente.php';
    }
} else {
    require_once $basePath . 'login.php';
}

