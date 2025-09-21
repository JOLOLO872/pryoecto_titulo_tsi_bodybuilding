<?php
session_start();
require_once __DIR__ . "/../../lib/asistencias.php";

if(!isset($_SESSION['usuario'])) {
    header("Location: ../../login.php");
    exit;
}

$asistencias = listarAsistencias();
include __DIR__ . "/../../partials/header.php";
include __DIR__ . "/../../partials/menu.php";
?>

<h2>Listado de Asistencias</h2>
<a href="crear.php">+ Registrar nueva asistencia</a>
<table border="1" cellpadding="5">
    <tr>
        <th>ID</th><th>Cliente</th><th>Fecha Ingreso</th><th>Hora Salida</th><th>Duración (min)</th><th>Acciones</th>
    </tr>
    <?php foreach($asistencias as $a): ?>
    <tr>
        <td><?= $a['idAsistencia'] ?></td>
        <td><?= htmlspecialchars($a['nombreCliente'] . " " . $a['apellidoCliente']) ?></td>
        <td><?= $a['fechaIngreso'] ?></td>
        <td><?= $a['horaSalida'] ?></td>
        <td><?= $a['duracionMinutos'] ?></td>
        <td>
            <a href="editar.php?id=<?= $a['idAsistencia'] ?>">Editar</a> |
            <a href="eliminar.php?id=<?= $a['idAsistencia'] ?>" onclick="return confirm('¿Seguro que deseas eliminar esta asistencia?');">Eliminar</a>
        </td>
    </tr>
    <?php endforeach; ?>
</table>

<?php include __DIR__ . "/../../partials/footer.php"; ?>
