<?php
session_start();
if (!isset($_SESSION['usuario']) || $_SESSION['usuario']['rol'] !== 'cliente') {
    header("Location: ../login.php"); exit;
}
$rutCliente = $_SESSION['usuario']['rutCliente'];
?>
<!DOCTYPE html>
<html>
<head><title>Panel Cliente</title></head>
<body>
<h1>Bienvenido <?= $_SESSION['usuario']['nombre']; ?></h1>
<nav>
    <ul>
        <li><a href="../membresia/listar.php?rut=<?= $rutCliente ?>">Mi Membresía</a></li>
        <li><a href="../rutinas/listar.php?rut=<?= $rutCliente ?>">Mis Rutinas</a></li>
        <li><a href="../evaluaciones/listar.php?rut=<?= $rutCliente ?>">Mis Evaluaciones</a></li>
        <li><a href="../asistencias/listar.php?rut=<?= $rutCliente ?>">Mis Asistencias</a></li>
    </ul>
</nav>
<a href="../logout.php">Cerrar Sesión</a>
</body>
</html>
