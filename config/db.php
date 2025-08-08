<?php
$host = 'localhost';
$dbname = 'reserva_canchas';
$username = 'adminbd';
$password = '123#Admin';

try {
    $conn = new PDO("sqlsrv:Server=$host;Database=$dbname", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Error de conexión a SQL Server: " . $e->getMessage());
}
?>
