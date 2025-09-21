<?php
require_once __DIR__ . "/../../lib/planes.php";
$planes = listarPlanes();
include __DIR__ . "/../../partials/header.php";
?>

<h2>Listado de Planes</h2>
<a href="crear.php">+ Registrar nuevo plan</a>
<table border="1" cellpadding="5">
<tr>
<th>ID</th><th>Tipo</th><th>Duración</th><th>Valor</th><th>Acciones</th>
</tr>
<?php foreach($planes as $p): ?>
<tr>
<td><?= $p['idPlan'] ?></td>
<td><?= $p['tipoPlan'] ?></td>
<td><?= $p['duracion'] ?></td>
<td><?= $p['valor'] ?></td>
<td>
<a href="editar.php?id=<?= $p['idPlan'] ?>">Editar</a> |
<a href="eliminar.php?id=<?= $p['idPlan'] ?>">Eliminar</a>
</td>
</tr>
<?php endforeach; ?>
</table>

<?php include __DIR__ . "/../../partials/footer.php"; ?>
