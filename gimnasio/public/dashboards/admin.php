<?php
session_start();
if (!isset($_SESSION['usuario']) || $_SESSION['usuario']['rol'] !== 'administrador') {
    header("Location: ../login.php"); exit;
}
?>
<!DOCTYPE html>
<html>
<head><title>Panel Administrador</title></head>
<body>
<h1>Bienvenido Admin <?= $_SESSION['usuario']['nombre']; ?></h1>
<nav>
    <ul>
        <li><a href="../usuarios/listar.php">Gestionar Usuarios</a></li>
        <li><a href="../clientes/listar.php">Gestionar Clientes</a></li>
        <li><a href="../instructores/listar.php">Gestionar Instructores</a></li>
        <li><a href="../planes/listar.php">Gestionar Planes</a></li>
        <li><a href="../membresia/listar.php">Gestionar Membresías</a></li>
        <li><a href="../rutinas/listar.php">Gestionar Rutinas</a></li>
        <li><a href="../evaluaciones/listar.php">Gestionar Evaluaciones</a></li>
    </ul>
</nav>
<a href="../logout.php">Cerrar Sesión</a>
</body>
</html>
