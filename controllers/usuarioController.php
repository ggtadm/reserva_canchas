<?php
// controllers/usuarioController.php

session_start();
require_once '../config/db.php';

// ==========================
// REGISTRO DE NUEVO USUARIO
// ==========================

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['accion']) && $_POST['accion'] === 'registrar') {
    $cedula = $_POST['cedula'];
    $correo = $_POST['correo'];
    $clave = $_POST['contrasena'];
    $rol = $_POST['rol'];

    // Encriptar la contraseña
    $claveHash = password_hash($clave, PASSWORD_DEFAULT);

    try {
        $stmt = $conn->prepare("INSERT INTO Usuarios (CedulaID, Correo, Contrasena, Rol) VALUES (?, ?, ?, ?)");
        $stmt->execute([$cedula, $correo, $claveHash, $rol]);

        header("Location: ../views/login.php?registro=ok");
        exit;
    } catch (PDOException $e) {
        header("Location: ../views/login.php?error=" . urlencode($e->getMessage()));
        exit;
    }
}

// ==========================
// LISTAR USUARIOS (solo admin)
// ==========================
if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['listar']) && $_SESSION['rol'] === 'admin') {
    try {
        $stmt = $conn->query("SELECT u.UsuarioID, u.CedulaID, u.Correo, u.Rol, u.Activo,
                                     c.Nombre + ' ' + c.Apellido AS NombreCompleto
                              FROM Usuarios u
                              LEFT JOIN Clientes c ON u.CedulaID = c.CedulaID");

        $usuarios = $stmt->fetchAll(PDO::FETCH_ASSOC);
        return $usuarios;

    } catch (PDOException $e) {
        echo "Error al consultar usuarios: " . $e->getMessage();
    }
}

// ==========================
// ACTIVAR / DESACTIVAR USUARIO
// ==========================
if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['activar']) && $_SESSION['rol'] === 'admin') {
    $id = $_GET['activar'];
    $estado = $_GET['estado'];

    try {
        $stmt = $conn->prepare("UPDATE Usuarios SET Activo = ? WHERE UsuarioID = ?");
        $stmt->execute([$estado, $id]);

        header("Location: ../views/gestionar_usuarios.php?msg=estadoActualizado");
        exit;
    } catch (PDOException $e) {
        echo "Error al actualizar estado: " . $e->getMessage();
    }
}
?>
