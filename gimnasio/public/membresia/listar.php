<?php
require_once __DIR__ . "/../../lib/membresia.php";
$membresias = listarMembresias();
include __DIR__ . "/../../partials/header.php";
?>

<h2>Listado de Membresías</h2>
<a href="crear.php">+ Registrar nueva membresía</a>
<table border="1" cellpadding="5">
<tr>
<th>ID</th><th>Cliente</th><th>Plan</th><th>Inicio</th><th>Término</th><th>Estado</th><th>Acciones</th>
</tr>
<?php foreach($membresias as $m): ?>
<tr>
<td><?= $m['numMembresia'] ?></td>
<td><?= $m['nombreCliente']." ".$m['apellidoCliente'] ?></td>
<td><?= $m['tipoPlan'] ?></td>
<td><?= $m['fechaInicio'] ?></td>
<td><?= $m['fechaTermino'] ?></td>
<td><?= $m['estado'] ?></td>
<td>
<a href="editar.php?id=<?= $m['numMembresia'] ?>">Editar</a> |
<a href="eliminar.php?id=<?= $m['numMembresia'] ?>">Eliminar</a>
</td>
</tr>
<?php endforeach; ?>
</table>

<?php include __DIR__ . "/../../partials/footer.php"; ?>
