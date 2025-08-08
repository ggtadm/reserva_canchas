<?php
// Inicia la sesión solo si no está activa
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Si ya hay sesión iniciada, redirige al dashboard según el rol
if (isset($_SESSION['usuario'])) {
    header("Location: dashboard_" . $_SESSION['rol'] . ".php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Login | Reserva Canchas</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light d-flex justify-content-center align-items-center vh-100">

    <div class="card p-4 shadow" style="width: 100%; max-width: 400px;">
        <h3 class="text-center">Iniciar Sesión</h3>

        <?php if (isset($_GET['error'])): ?>
            <div class="alert alert-danger">Credenciales inválidas</div>
        <?php endif; ?>
        <?php if (isset($_GET['registro'])): ?>
            <div class="alert alert-success">Registro exitoso. Ahora podés iniciar sesión.</div>
        <?php endif; ?>

        <!-- Apunta al archivo puente dentro de public -->
        <form action="../public/login_action.php" method="POST">
            <div class="mb-3">
                <label for="correo" class="form-label">Correo</label>
                <input type="email" name="correo" class="form-control" required>
            </div>
            <div class="mb-3">
                <label for="contrasena" class="form-label">Contraseña</label>
                <input type="password" name="contrasena" class="form-control" required>
            </div>
            <button type="submit" class="btn btn-primary w-100">Ingresar</button>
        </form>

        <div class="mt-3 text-center">
            <a href="registro.php">¿No tenés cuenta? Registrate</a>
        </div>
    </div>

</body>
</html>
