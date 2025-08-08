<?php
// models/Cancha.php

class Cancha {
    private $conn;

    public function __construct($conexion) {
        $this->conn = $conexion;
    }

    // Insertar nueva cancha
    public function crear($nombre, $estado, $precio, $descripcion, $tipo) {
        $stmt = $this->conn->prepare("INSERT INTO Cancha (Nombre, Estado, PrecioPorHora, Descripcion, Tipo)
                                      VALUES (?, ?, ?, ?, ?)");
        return $stmt->execute([$nombre, $estado, $precio, $descripcion, $tipo]);
    }

    // Obtener todas las canchas
    public function obtenerTodas() {
        $stmt = $this->conn->query("SELECT * FROM Cancha");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Consultar canchas disponibles hoy
    public function obtenerDisponibles() {
        $stmt = $this->conn->query("SELECT * FROM vw_DisponibilidadCanchas");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // (Opcional) eliminar cancha
    public function eliminar($canchaID) {
        $stmt = $this->conn->prepare("DELETE FROM Cancha WHERE CanchaID = ?");
        return $stmt->execute([$canchaID]);
    }
}
?>
