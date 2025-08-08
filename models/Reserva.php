<?php
// models/Reserva.php

class Reserva {
    private $conn;

    public function __construct($conexion) {
        $this->conn = $conexion;
    }

    // Crear una nueva reservación usando el procedimiento almacenado
    public function crear($cedula, $canchaID, $fecha, $horaInicio, $horaFin, $estado = 'Pendiente') {
        $stmt = $this->conn->prepare("EXEC sp_InsertarReserva ?, ?, ?, ?, ?, ?");
        return $stmt->execute([$cedula, $canchaID, $fecha, $horaInicio, $horaFin, $estado]);
    }

    // Obtener todas las reservaciones de un cliente
    public function obtenerPorCedula($cedula) {
        $stmt = $this->conn->prepare("SELECT * FROM vw_ReservasClientes WHERE CedulaID = ?");
        $stmt->execute([$cedula]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Obtener todas las reservaciones (admin)
    public function obtenerTodas() {
        $stmt = $this->conn->query("SELECT * FROM vw_ReservasClientes");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Eliminar una reservación (opcional)
    public function eliminar($reservaID) {
        $stmt = $this->conn->prepare("EXEC sp_EliminarReserva ?");
        return $stmt->execute([$reservaID]);
    }
}
?>
