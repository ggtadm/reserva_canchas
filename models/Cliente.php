<?php
// models/Cliente.php

class Cliente {
    private $conn;

    public function __construct($conexion) {
        $this->conn = $conexion;
    }

    // Crear nuevo cliente
    public function crear($cedula, $nombre, $apellido, $telefono, $correo) {
        $stmt = $this->conn->prepare("EXEC sp_InsertarCliente ?, ?, ?, ?, ?");
        return $stmt->execute([$cedula, $nombre, $apellido, $telefono, $correo]);
    }

    // Consultar cliente por cédula
    public function obtenerPorCedula($cedula) {
        $stmt = $this->conn->prepare("SELECT * FROM Clientes WHERE CedulaID = ?");
        $stmt->execute([$cedula]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // (Opcional) actualizar cliente
    public function actualizar($cedula, $nombre, $apellido, $telefono, $correo) {
        $stmt = $this->conn->prepare("UPDATE Clientes
                                      SET Nombre = ?, Apellido = ?, Telefono = ?, Correo = ?
                                      WHERE CedulaID = ?");
        return $stmt->execute([$nombre, $apellido, $telefono, $correo, $cedula]);
    }
}
?>
