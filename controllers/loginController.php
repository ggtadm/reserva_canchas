<?php
// controllers/loginController.php

session_start();
require_once '../config/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $correo = $_POST['correo'];
    $clave = $_POST['contrasena'];

    $sql = "SELECT * FROM Usuarios WHERE Correo = ? AND Activo = 1";
    $stmt = $conn->prepare($sql);
    $stmt->execute([$correo]);
    $usuario = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($usuario && password_verify($clave, $usuario['Contrasena'])) {
        $_SESSION['usuario'] = $usuario['Correo'];
        $_SESSION['rol'] = $usuario['Rol'];
        $_SESSION['nombre'] = $usuario['Correo']; // Podés cambiarlo por nombre real si unís con Clientes

        // Redirige al dashboard según el rol
        header("Location: ../views/dashboard_" . $usuario['Rol'] . ".php");
        exit;
    } else {
        header("Location: ../views/login.php?error=1");
        exit;
    }
}
?>
