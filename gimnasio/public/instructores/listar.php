<?php
require_once __DIR__ . "/../../lib/instructores.php";
$instructores = listarInstructores();
?>
<?php include __DIR__ . "/../../partials/header.php"; ?>
<h2>Listar Instructores</h2>
<a href="crear.php">+ Registrar nuevo instructor</a>
<table border="1" cellpadding="5">
    <tr>
        <th>RUT</th><th>Nombre</th><th>Correo</th><th>Acciones</th>
    </tr>
    <?php foreach ($instructores as $i): ?>
    <tr>
        <td><?= $i['rutInstructor'] ?></td>
        <td><?= $i['nombreInstructor'] ?></td>
        <td><?= $i['correoInstructor'] ?></td>
        <td>
            <a href="editar.php?rut=<?= $i['rutInstructor'] ?>">Editar</a> |
            <a href="eliminar.php?rut=<?= $i['rutInstructor'] ?>" onclick="return confirm('¿Seguro que deseas eliminar este instructor?');">Eliminar</a>
        </td>
    </tr>
    <?php endforeach; ?>
</table>

<?php include __DIR__ . "/../../partials/footer.php"; ?>