<?php
require_once __DIR__ ."/../../lib/clientes.php";
$clientes = listarClientes();
?>
<?php include __DIR__ . "/../../partials/header.php"; ?>

<h2>Lista de Clientes</h2>
<a href="crear.php">+Registrar nuevo cliente </a>
<table border="1" cellpadding="5">
    <tr>
        <th>RUT</th><th>Nombre</th><th>Apellido</th><th>Sexo</th><th>Teléfono</th><th>Correo</th><th>Acciones</th>
    </tr>
    <?php foreach ($clientes as $c): ?>
        <tr>
            <td><?= $c['rutCliente']?></td>
            <td><?= $c['nombreCliente']?></td>
            <td><?= $c['apellidoCliente'] ?></td>
            <td><?= $c['sexo'] ?></td>
            <td><?= $c['telefono'] ?></td>
            <td><?= $c['correoElectronico'] ?></td>
            <td>
                <a href="editar.php?rut=<?= $c['rutCliente'] ?>">Editar</a> |
                <a href="eliminar.php?rut=<?= $c['rutCliente'] ?>" onclick="return confirm('¿Seguro que deseas eliminar?');">Eliminar</a>
            </td>
        </tr>
        <?php endforeach; ?>
</table>
<?php include __DIR__ . "/../../partials/footer.php"; ?>


//quiero que me dejes todo completo el crear el listar el editar y el eliminar pero tambien quiero que vayamos paso a paso para poder entender.
Adwemas tengo una duda que hace un rato cuando partimos con el proyecto,me hiciste crear unos archivos que era crearAdmin.php y login.php, queria saber si esque esta bien que esos archivos esten en public o tengo que moverlos a otra carpeta o si esos archivos ya no se usaran 