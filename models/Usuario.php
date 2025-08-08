<?php
// models/Usuario.php

class Usuario {
    private $conn;

    public function __construct($conexion) {
        $this->conn = $conexion;
    }

    public function obtenerPorCorreo($correo) {
        $stmt = $this->conn->prepare("SELECT * FROM Usuarios WHERE Correo = ? AND Activo = 1");
        $stmt->execute([$correo]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function crear($cedula, $correo, $clave, $rol) {
        $hash = password_hash($clave, PASSWORD_DEFAULT);
        $stmt = $this->conn->prepare("INSERT INTO Usuarios (CedulaID, Correo, Contrasena, Rol) VALUES (?, ?, ?, ?)");
        return $stmt->execute([$cedula, $correo, $hash, $rol]);
    }

    public function listarTodos() {
        $sql = "SELECT u.UsuarioID, u.CedulaID, u.Correo, u.Rol, u.Activo,
                       c.Nombre + ' ' + c.Apellido AS NombreCompleto
                FROM Usuarios u
                LEFT JOIN Clientes c ON u.CedulaID = c.CedulaID";

        $stmt = $this->conn->query($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function cambiarEstado($usuarioID, $estado) {
        $stmt = $this->conn->prepare("UPDATE Usuarios SET Activo = ? WHERE UsuarioID = ?");
        return $stmt->execute([$estado, $usuarioID]);
    }
}
?>
