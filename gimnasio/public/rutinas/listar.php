<?php
require_once __DIR__ . "/../../lib/rutinas.php";
require_once __DIR__ . "/../../lib/clientes.php";
require_once __DIR__ . "/../../lib/tipoentrenamiento.php";
include __DIR__ . "/../../partials/header.php"; 
include __DIR__ . "/../../partials/menu.php"; 

$clientes = listarClientes();
$tipos = listarTiposEntrenamiento();
$estados = ['activa', 'inactiva'];

// Capturar filtros
$filtroCliente = $_GET['rutCliente'] ?? '';
$filtroTipo = $_GET['idTipoEntrenamiento'] ?? '';
$filtroEstado = $_GET['estado'] ?? '';

// Función para rutinas filtradas
function obtenerRutinasFiltradas($rutCliente, $idTipoEntrenamiento, $estado){
    global $conn;
    $sql = "SELECT r.idRutina, r.nombreRutina, r.ejercicios, r.fechaCreacion, r.fechaTermino, r.estado,
                   c.nombre AS nombreCliente, c.apellido AS apellidoCliente, t.nombre AS tipoEntrenamiento
            FROM rutina r
            JOIN cliente c ON r.rutCliente = c.rutCliente
            JOIN tipoentrenamiento t ON r.idTipoEntrenamiento = t.idTipoEntrenamiento
            WHERE 1=1";
    $params = [];
    $tipos = '';

    if($rutCliente != ''){
        $sql .= " AND r.rutCliente=?";
        $params[] = $rutCliente;
        $tipos .= 's';
    }
    if($idTipoEntrenamiento != ''){
        $sql .= " AND r.idTipoEntrenamiento=?";
        $params[] = $idTipoEntrenamiento;
        $tipos .= 'i';
    }
    if($estado != ''){
        $sql .= " AND r.estado=?";
        $params[] = $estado;
        $tipos .= 's';
    }

    $stmt = $conn->prepare($sql);
    if(count($params) > 0) $stmt->bind_param($tipos, ...$params);
    $stmt->execute();
    return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
}

$rutinas = obtenerRutinasFiltradas($filtroCliente, $filtroTipo, $filtroEstado);
?>

<?php include __DIR__ . "/../../partials/header.php"; ?>

<h2>Lista de Rutinas</h2>
<a href="crear.php">Nueva Rutina</a>

<!-- Filtros -->
<form method="get">
    <label>Cliente:</label>
    <select name="rutCliente">
        <option value="">Todos</option>
        <?php foreach($clientes as $c): ?>
            <option value="<?= $c['rutCliente'] ?>" <?= ($filtroCliente==$c['rutCliente'])?'selected':'' ?>>
                <?= $c['nombreCliente'].' '.$c['apellidoCliente'] ?>
            </option>
        <?php endforeach; ?>
    </select>

    <label>Tipo Entrenamiento:</label>
    <select name="idTipoEntrenamiento">
        <option value="">Todos</option>
        <?php foreach($tipos as $t): ?>
            <option value="<?= $t['idTipoEntrenamiento'] ?>" <?= ($filtroTipo==$t['idTipoEntrenamiento'])?'selected':'' ?>>
                <?= $t['nombre'] ?>
            </option>
        <?php endforeach; ?>
    </select>

    <label>Estado:</label>
    <select name="estado">
        <option value="">Todos</option>
        <?php foreach($estados as $e): ?>
            <option value="<?= $e ?>" <?= ($filtroEstado==$e)?'selected':'' ?>><?= ucfirst($e) ?></option>
        <?php endforeach; ?>
    </select>

    <button type="submit">Filtrar</button>
    <a href="listar.php">Limpiar</a>
</form>

<!-- Tabla -->
<table border="1" cellpadding="8">
<tr>
    <th>ID Rutina</th>
    <th>Cliente</th>
    <th>Nombre Rutina</th>
    <th>Tipo Entrenamiento</th>
    <th>Ejercicios</th>
    <th>Fecha Creación</th>
    <th>Fecha Término</th>
    <th>Estado</th>
    <th>Acciones</th>
</tr>
<?php foreach($rutinas as $r): ?>
<tr>
    <td><?= $r['idRutina'] ?></td>
    <td><?= $r['nombreCliente'].' '.$r['apellidoCliente'] ?></td>
    <td><?= $r['nombreRutina'] ?></td>
    <td><?= $r['tipoEntrenamiento'] ?></td>
    <td><?= $r['ejercicios'] ?></td>
    <td><?= $r['fechaCreacion'] ?></td>
    <td><?= $r['fechaTermino'] ?></td>
    <td><?= ucfirst($r['estado']) ?></td>
    <td>
        <a href="editar.php?id=<?= $r['idRutina'] ?>">Editar</a> | 
        <a href="eliminar.php?id=<?= $r['idRutina'] ?>" onclick="return confirm('¿Seguro de eliminar?')">Eliminar</a>
    </td>
</tr>
<?php endforeach; ?>
</table>

<?php include __DIR__ . "/../../partials/footer.php"; ?>
