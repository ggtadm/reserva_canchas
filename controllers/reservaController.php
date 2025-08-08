<?php
// controllers/reservaController.php

session_start();
require_once '../config/db.php';

if (!isset($_SESSION['usuario']) || $_SESSION['rol'] !== 'cliente') {
    header("Location: ../views/login.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $cedula = $_POST['cedula'];            // debe venir desde sesión o formulario
    $canchaID = $_POST['cancha_id'];
    $fecha = $_POST['fecha'];
    $horaInicio = $_POST['hora_inicio'];
    $horaFin = $_POST['hora_fin'];
    $estado = 'Pendiente';

    try {
        $stmt = $conn->prepare("EXEC sp_InsertarReserva ?, ?, ?, ?, ?, ?");
        $stmt->execute([
            $cedula,
            $canchaID,
            $fecha,
            $horaInicio,
            $horaFin,
            $estado
        ]);

        header("Location: ../views/dashboard_cliente.php?msg=ok");
        exit;

    } catch (PDOException $e) {
        header("Location: ../views/formulario_reserva.php?error=" . urlencode($e->getMessage()));
        exit;
    }
}
?>
