<?php
// controllers/canchaController.php

session_start();
require_once '../config/db.php';

if (!isset($_SESSION['usuario']) || $_SESSION['rol'] !== 'admin') {
    header("Location: ../views/login.php");
    exit;
}

// ==========================
// AGREGAR NUEVA CANCHA
// ==========================
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['accion']) && $_POST['accion'] === 'agregar') {
    $nombre = $_POST['nombre'];
    $estado = $_POST['estado'];
    $precio = $_POST['precio'];
    $descripcion = $_POST['descripcion'];
    $tipo = $_POST['tipo'];

    try {
        $stmt = $conn->prepare("INSERT INTO Cancha (Nombre, Estado, PrecioPorHora, Descripcion, Tipo)
                                VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$nombre, $estado, $precio, $descripcion, $tipo]);

        header("Location: ../views/gestionar_canchas.php?msg=ok");
        exit;
    } catch (PDOException $e) {
        header("Location: ../views/gestionar_canchas.php?error=" . urlencode($e->getMessage()));
        exit;
    }
}

// ==========================
// CONSULTAR TODAS LAS CANCHAS
// ==========================

if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['listar'])) {
    try {
        $stmt = $conn->query("SELECT * FROM Cancha");
        $canchas = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // Este resultado puede usarse dentro de una vista si se incluye con require
        return $canchas;

    } catch (PDOException $e) {
        echo "Error: " . $e->getMessage();
    }
}
?>
