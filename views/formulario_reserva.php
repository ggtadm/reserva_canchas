<?php
session_start();
if (!isset($_SESSION['usuario']) || $_SESSION['rol'] !== 'cliente') {
    header("Location: login.php");
    exit;
}

require_once '../config/db.php';

// Obtener lista de canchas disponibles HOY
$stmt = $conn->query("SELECT * FROM vw_DisponibilidadCanchas");
$canchas = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Reservar Cancha</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">
    <h2 class="text-center">Reservar Cancha</h2>

    <?php if (isset($_GET['error'])): ?>
        <div class="alert alert-danger"><?php echo urldecode($_GET['error']); ?></div>
    <?php endif; ?>

    <form action="../controllers/reservaController.php" method="POST" class="mt-4">

        <!-- Cédula (en sesión o manual por ahora) -->
        <input type="hidden" name="cedula" value="0101"> <!-- Reemplazar por $_SESSION['cedula'] si se almacena -->

        <!-- Canchas disponibles -->
        <div class="mb-3">
            <label class="form-label">Cancha</label>
            <select name="cancha_id" class="form-select" required>
                <option value="">Seleccione una cancha</option>
                <?php foreach ($canchas as $cancha): ?>
                    <option value="<?= $cancha['CanchaID'] ?>">
                        <?= $cancha['Nombre'] ?> (<?= $cancha['Tipo'] ?>)
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <!-- Fecha de la reservación -->
        <div class="mb-3">
            <label class="form-label">Fecha</label>
            <input type="date" name="fecha" class="form-control" required min="<?= date('Y-m-d') ?>">
        </div>

        <!-- Hora inicio y fin -->
        <div class="mb-3">
            <label class="form-label">Hora de Inicio</label>
            <input type="time" name="hora_inicio" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Hora de Fin</label>
            <input type="time" name="hora_fin" class="form-control" required>
        </div>

        <button type="submit" class="btn btn-success w-100">Reservar</button>
    </form>
</div>

</body>
</html>
