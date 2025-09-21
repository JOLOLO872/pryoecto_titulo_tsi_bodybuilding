<?php
session_start();

// Verificar sesión y rol
if(!isset($_SESSION['usuario']) || $_SESSION['usuario']['rol'] !== 'recepcionista'){
    header("Location: ../login.php");
    exit;
}

include __DIR__ . "/../partials/header.php";
include __DIR__ . "/../partials/menu.php";
?>

<div class="container">
    <h1>Bienvenido, <?= htmlspecialchars($_SESSION['usuario']['nombreUsuario']) ?> (Recepcionista)</h1>
    <p>Desde aquí puedes gestionar clientes, asistencias y membresías.</p>

    <h2>Accesos rápidos</h2>
    <ul>
        <li><a class="button" href="/clientes/listar.php">Gestionar Clientes</a></li>
        <li><a class="button" href="/asistencias/listar.php">Registrar Asistencias</a></li>
        <li><a class="button" href="/membresias/listar.php">Gestionar Membresías</a></li>
    </ul>
</div>

<?php include __DIR__ . "/../partials/footer.php"; ?>
