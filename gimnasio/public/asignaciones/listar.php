<?php
require_once __DIR__ . "/../../lib/asignaciones.php";
require_once __DIR__ . "/../../lib/clientes.php";
require_once __DIR__ . "/../../lib/instructores.php";

$clientes = listarClientes();
$instructores = listarInstructores();

// Capturar filtros enviados desde formulario
$filtroCliente = $_GET['rutCliente'] ?? '';
$filtroInstructor = $_GET['rutInstructor'] ?? '';
$filtroFecha = $_GET['fechaAsignacion'] ?? '';

// Parámetros de orden y paginación
$orderBy = $_GET['orderBy'] ?? 'a.fechaAsignacion';
$orderDir = $_GET['orderDir'] ?? 'ASC';
$page = max(1, (int)($_GET['page'] ?? 1));
$perPage = 5;
$offset = ($page - 1) * $perPage;

// Obtener asignaciones filtradas con paginación
$totalAsignaciones = contarAsignacionesFiltradas($filtroCliente, $filtroInstructor, $filtroFecha);
$asignaciones = obtenerAsignacionesFiltradas($filtroCliente, $filtroInstructor, $filtroFecha, $orderBy, $orderDir, $perPage, $offset);

// Función para invertir dirección de orden
function invertOrder($dir) {
    return strtoupper($dir) === 'ASC' ? 'DESC' : 'ASC';
}

include __DIR__ . "/../../partials/header.php";
?>

<h2>Lista de Asignaciones</h2>
<a href="crear.php">Nueva Asignación</a>

<!-- Formulario de filtros -->
<form method="get">
    <label>Cliente:</label>
    <select name="rutCliente">
        <option value="">Todos</option>
        <?php foreach ($clientes as $c): ?>
            <option value="<?= $c['rutCliente'] ?>" <?= $c['rutCliente'] === $filtroCliente ? 'selected' : '' ?>>
                <?= $c['nombreCliente'] . " " . $c['apellidoCliente'] ?>
            </option>
        <?php endforeach; ?>
    </select>

    <label>Instructor:</label>
    <select name="rutInstructor">
        <option value="">Todos</option>
        <?php foreach ($instructores as $i): ?>
            <option value="<?= $i['rutInstructor'] ?>" <?= $i['rutInstructor'] === $filtroInstructor ? 'selected' : '' ?>>
                <?= $i['nombreInstructor'] ?>
            </option>
        <?php endforeach; ?>
    </select>

    <label>Fecha:</label>
    <input type="date" name="fechaAsignacion" value="<?= $filtroFecha ?>">

    <button type="submit">Filtrar</button>
    <a href="listar.php">Limpiar</a>
</form>

<table border="1" cellpadding="8">
    <tr>
        <th><a href="?<?= http_build_query(array_merge($_GET, ['orderBy'=>'a.idAsignacion','orderDir'=>invertOrder($orderDir)])) ?>">ID Asignación</a></th>
        <th>ID Cliente</th>
        <th><a href="?<?= http_build_query(array_merge($_GET, ['orderBy'=>'c.nombreCliente','orderDir'=>invertOrder($orderDir)])) ?>">Nombre Cliente</a></th>
        <th>ID Instructor</th>
        <th><a href="?<?= http_build_query(array_merge($_GET, ['orderBy'=>'i.nombreInstructor','orderDir'=>invertOrder($orderDir)])) ?>">Nombre Instructor</a></th>
        <th><a href="?<?= http_build_query(array_merge($_GET, ['orderBy'=>'a.fechaAsignacion','orderDir'=>invertOrder($orderDir)])) ?>">Fecha Asignación</a></th>
        <th>Acciones</th>
    </tr>
    <?php foreach ($asignaciones as $a): ?>
        <tr>
            <td><?= $a['idAsignacion'] ?></td>
            <td><?= $a['rutCliente'] ?></td>
            <td><?= $a['nombreCliente'] . " " . $a['apellidoCliente'] ?></td>
            <td><?= $a['rutInstructor'] ?></td>
            <td><?= $a['nombreInstructor'] ?></td>
            <td><?= $a['fechaAsignacion'] ?></td>
            <td>
                <a href="editar.php?id=<?= $a['idAsignacion'] ?>">Editar</a> | 
                <a href="eliminar.php?id=<?= $a['idAsignacion'] ?>" onclick="return confirm('¿Seguro de eliminar?')">Eliminar</a>
            </td>
        </tr>
    <?php endforeach; ?>
</table>

<!-- Paginación -->
<div style="margin-top:10px;">
<?php
$totalPages = ceil($totalAsignaciones / $perPage);
for ($p = 1; $p <= $totalPages; $p++): ?>
    <a href="?<?= http_build_query(array_merge($_GET, ['page'=>$p])) ?>" style="<?= $p==$page?'font-weight:bold;':'' ?>"><?= $p ?></a>
<?php endfor; ?>
</div>

<?php include __DIR__ . "/../../partials/footer.php"; ?>
