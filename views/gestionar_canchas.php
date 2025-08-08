<?php
session_start();
if (!isset($_SESSION['usuario']) || $_SESSION['rol'] !== 'admin') {
    header("Location: login.php");
    exit;
}

require_once '../config/db.php';

// Obtener todas las canchas
$stmt = $conn->query("SELECT * FROM Cancha");
$canchas = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Gestionar Canchas</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">
    <h2 class="text-center">Administración de Canchas</h2>

    <?php if (isset($_GET['msg']) && $_GET['msg'] === 'ok'): ?>
        <div class="alert alert-success">Cancha agregada correctamente</div>
    <?php elseif (isset($_GET['error'])): ?>
        <div class="alert alert-danger"><?= urldecode($_GET['error']) ?></div>
    <?php endif; ?>

    <h4 class="mt-4">Agregar Nueva Cancha</h4>
    <form action="../controllers/canchaController.php" method="POST" class="row g-3">
        <input type="hidden" name="accion" value="agregar">

        <div class="col-md-6">
            <label class="form-label">Nombre</label>
            <input type="text" name="nombre" class="form-control" required>
        </div>
        <div class="col-md-6">
            <label class="form-label">Estado</label>
            <select name="estado" class="form-select" required>
                <option value="Disponible">Disponible</option>
                <option value="Ocupada">Ocupada</option>
                <option value="Mantenimiento">Mantenimiento</option>
            </select>
        </div>
        <div class="col-md-4">
            <label class="form-label">Precio por hora (₡)</label>
            <input type="number" name="precio" class="form-control" step="0.01" required>
        </div>
        <div class="col-md-4">
            <label class="form-label">Tipo</label>
            <input type="text" name="tipo" class="form-control" placeholder="Fútbol 5 / 7" required>
        </div>
        <div class="col-md-4">
            <label class="form-label">Descripción</label>
            <input type="text" name="descripcion" class="form-control">
        </div>

        <div class="col-12">
            <button type="submit" class="btn btn-primary w-100">Guardar Cancha</button>
        </div>
    </form>

    <hr class="my-4">

    <h4>Listado de Canchas</h4>
    <table class="table table-bordered">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Estado</th>
                <th>Precio</th>
                <th>Tipo</th>
                <th>Descripción</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($canchas as $c): ?>
            <tr>
                <td><?= $c['CanchaID'] ?></td>
                <td><?= $c['Nombre'] ?></td>
                <td><?= $c['Estado'] ?></td>
                <td>₡<?= number_format($c['PrecioPorHora'], 2) ?></td>
                <td><?= $c['Tipo'] ?></td>
                <td><?= $c['Descripcion'] ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

</body>
</html>
