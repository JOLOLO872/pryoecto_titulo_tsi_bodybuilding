<?php
session_start();
if(!isset($_SESSION['usuario']) || $_SESSION['usuario']['rol'] !== 'instructor'){
    header("Location: ../login.php"); exit;
}
?>
<!DOCTYPE html>
<html>
<head><title>Panel Instructor</title></head>
<body>
<h1>Bienvenido Instructor <?= $_SESSION['usuario']['nombre']; ?></h1>
<nav>
    <ul>
        <li><a href="../clientes/listar.php">Ver Clientes</a></li>
        <li><a href="../rutinas/listar.php">Gestionar Rutinas</a></li>
        <li><a href="../evaluaciones/listar.php">Gestionar Evaluaciones</a></li>
        <li><a href="../asistencias/listar.php">Gestionar Asistencias</a></li>
    </ul>
</nav>
<a href="../logout.php">Cerrar Sesión</a>
</body>
</html>