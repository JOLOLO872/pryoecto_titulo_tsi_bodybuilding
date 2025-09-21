<?php
session_start();
if (!isset($_SESSION['usuario']) || $_SESSION['usuario']['rol'] !== 'recepcionista') {
    header("Location: ../login.php"); exit;
}
?>
<!DOCTYPE html>
<html>
<head><title>Panel Recepción</title></head>
<body>
<h1>Bienvenido Recepcionista <?= $_SESSION['usuario']['nombre']; ?></h1>
<nav>
    <ul>
        <li><a href="../asistencias/listar.php">Registrar / Ver Asistencias</a></li>
        <li><a href="../membresia/listar.php">Ver Membresías</a></li>
        <li><a href="../clientes/listar.php">Gestionar Clientes</a></li>
    </ul>
</nav>
<a href="../logout.php">Cerrar Sesión</a>
</body>
</html>
