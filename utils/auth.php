<?php
// utils/auth.php

function verificar_sesion() {
    session_start();
    if (!isset($_SESSION['usuario'])) {
        header("Location: ../views/login.php");
        exit;
    }
}

function verificar_rol($rolEsperado) {
    verificar_sesion(); // Siempre verificar sesión primero
    if ($_SESSION['rol'] !== $rolEsperado) {
        header("Location: ../views/login.php");
        exit;
    }
}

function cerrar_sesion() {
    session_start();
    session_unset();
    session_destroy();
    header("Location: ../views/login.php");
    exit;
}
