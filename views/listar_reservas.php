<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    header("Location: login.php");
    exit;
}

require_once '../config/db.php';

// Detectar si es admin o cliente
$rol = $_SESSION['rol'];
$reservas = [];

try {
    if ($rol === 'admin') {
        $stmt = $conn->query("SELECT * FROM vw_ReservasClientes");
    } else {
        // Si tuvieras la cédula en sesión (recomendado)
        // $cedula = $_SESSION['cedula'];
        // $stmt = $conn->prepare("SELECT * FROM vw_ReservasClientes WHERE CedulaID = ?");
        // $stmt->execute([$cedula]);

        // Por ahora (hardcoded para pruebas)
        $stmt = $conn->prepare("SELECT * FROM vw_ReservasClientes WHERE CedulaID = ?");
        $stmt->execute(['0101']);
    }

    $reservas = $stmt->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    echo "Error al obtener reservas: " . $e->getMessage();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Listado de Reservas</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">
    <h2 class="text-center mb-4">
        <?= $rol === 'admin' ? 'Reservaciones del Sistema' : 'Mis Reservas' ?>
    </h2>

    <?php if (empty($reservas)): ?>
        <p class="text-center">No hay reservaciones registradas.</p>
    <?php else: ?>
        <table class="table table-bordered table-striped">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Fecha</th>
                    <th>Hora Inicio</th>
                    <th>Hora Fin</th>
                    <?php if ($rol === 'admin'): ?>
                        <th>Cliente</th>
                    <?php endif; ?>
                    <th>Estado</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($reservas as $r): ?>
                    <tr>
                        <td><?= $r['ReservaID'] ?></td>
                        <td><?= $r['Fecha'] ?></td>
                        <td><?= $r['HoraInicio'] ?></td>
                        <td><?= $r['HoraFin'] ?></td>
                        <?php if ($rol === 'admin'): ?>
                            <td><?= $r['Cliente'] ?? 'N/D' ?></td>
                        <?php endif; ?>
                        <td><?= $r['Estado'] ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>

</body>
</html>
