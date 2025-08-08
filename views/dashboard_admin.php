<?php
session_start();
if (!isset($_SESSION['usuario']) || $_SESSION['rol'] !== 'admin') {
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Panel Admin | Reserva Canchas</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark px-3">
    <a class="navbar-brand" href="#">Admin Reserva Canchas</a>
    <div class="collapse navbar-collapse">
        <ul class="navbar-nav ms-auto">
            <li class="nav-item"><a class="nav-link" href="gestionar_canchas.php">Canchas</a></li>
            <li class="nav-item"><a class="nav-link" href="listar_reservas.php">Reservas</a></li>
            <li class="nav-item"><a class="nav-link" href="gestionar_usuarios.php">Usuarios</a></li>
            <li class="nav-item"><a class="nav-link" href="../public/logout.php">Cerrar sesión</a></li>
        </ul>
    </div>
</nav>

<div class="container mt-5">
    <h2 class="text-center mb-4">Bienvenido, <?php echo $_SESSION['usuario']; ?> 👋</h2>

    <div class="row text-center">
        <div class="col-md-4">
            <a href="gestionar_canchas.php" class="btn btn-outline-primary w-100 p-3 mb-3">Gestionar Canchas</a>
        </div>
        <div class="col-md-4">
            <a href="listar_reservas.php" class="btn btn-outline-success w-100 p-3 mb-3">Ver Reservaciones</a>
        </div>
        <div class="col-md-4">
            <a href="gestionar_usuarios.php" class="btn btn-outline-warning w-100 p-3 mb-3">Administrar Usuarios</a>
        </div>
    </div>
</div>

</body>
</html>
