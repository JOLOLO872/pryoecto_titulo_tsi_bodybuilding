<?php
session_start();
?>
<nav>
    <ul>
        <?php if(isset($_SESSION['usuario'])): ?>
            <?php $rol = $_SESSION['usuario']['rol']; ?>
            <?php if($rol == 'administrador' || $rol == 'recepcionista'): ?>
                <li><a href="/clientes/listar.php">Clientes</a></li>
                <li><a href="/asistencias/listar.php">Asistencias</a></li>
                <li><a href="/membresias/listar.php">Membresías</a></li>
                <li><a href="/planes/listar.php">Planes</a></li>
            <?php endif; ?>
            <?php if($rol == 'instructor'): ?>
                <li><a href="/rutinas/listar.php">Rutinas</a></li>
            <?php endif; ?>
            <?php if($rol == 'cliente'): ?>
                <li><a href="/rutinas/listar.php">Mis Rutinas</a></li>
                <li><a href="/asistencias/listar.php">Mis Asistencias</a></li>
            <?php endif; ?>
            <li><a href="/logout.php">Cerrar sesión (<?= htmlspecialchars($_SESSION['usuario']['nombreUsuario']) ?>)</a></li>
        <?php else: ?>
            <li><a href="/login.php">Iniciar sesión</a></li>
        <?php endif; ?>
    </ul>
</nav>
<hr>
