<?php
session_start();
if (!isset($_SESSION['usuario']) || $_SESSION['rol'] !== 'cliente') {
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Panel Cliente | Reserva Canchas</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-success px-3">
    <a class="navbar-brand" href="#">Reserva Canchas</a>
    <div class="collapse navbar-collapse">
        <ul class="navbar-nav ms-auto">
            <li class="nav-item"><a class="nav-link" href="formulario_reserva.php">Reservar Cancha</a></li>
            <li class="nav-item"><a class="nav-link" href="listar_reservas.php">Mis Reservas</a></li>
            <li class="nav-item"><a class="nav-link" href="../public/logout.php">Cerrar sesión</a></li>
        </ul>
    </div>
</nav>

<div class="container mt-5">
    <h2 class="text-center mb-4">¡Hola, <?php echo $_SESSION['usuario']; ?>! ⚽</h2>

    <div class="row text-center">
        <div class="col-md-6">
            <a href="formulario_reserva.php" class="btn btn-outline-primary w-100 p-3 mb-3">Reservar Nueva Cancha</a>
        </div>
        <div class="col-md-6">
            <a href="listar_reservas.php" class="btn btn-outline-info w-100 p-3 mb-3">Ver Mis Reservas</a>
        </div>
    </div>
</div>

</body>
</html>
