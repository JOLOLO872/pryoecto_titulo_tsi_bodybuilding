<?php
require_once __DIR__ . "/../../lib/tipoentrenamiento.php";
$tipos = listarTiposEntrenamiento();
include __DIR__ . "/../../partials/header.php";
?>

<h2>Tipos de Entrenamiento</h2>
<a href="crear.php">Nuevo Tipo</a>

<table border="1" cellpadding="8">
    <tr>
        <th>ID</th>
        <th>Nombre</th>
        <th>Acciones</th>
    </tr>
    <?php foreach($tipos as $t): ?>
    <tr>
        <td><?= $t['idTipoEntrenamiento'] ?></td>
        <td><?= htmlspecialchars($t['nombre']) ?></td>
        <td>
            <a href="editar.php?id=<?= $t['idTipoEntrenamiento'] ?>">Editar</a> | 
            <a href="eliminar.php?id=<?= $t['idTipoEntrenamiento'] ?>" onclick="return confirm('¿Seguro de eliminar?')">Eliminar</a>
        </td>
    </tr>
    <?php endforeach; ?>
</table>

<?php include __DIR__ . "/../../partials/footer.php"; ?>
