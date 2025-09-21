<?php
session_start();
include_once __DIR__ . "/../../lib/rutinas.php";
include_once __DIR__ . "/../../lib/clientes.php";
include_once __DIR__ . "/../../lib/tipoentrenamiento.php";

// Validar rol
if (!isset($_SESSION['usuario']) || $_SESSION['usuario']['rol'] !== 'instructor') {
    echo "⚠️ No tienes permisos para crear rutinas.";
    exit;
}

$clientes = listarClientes();
$tipos = listarTiposEntrenamiento();
$mensaje = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $rutCliente = $_POST['rutCliente'];
    $nombreRutina = trim($_POST['nombreRutina']);
    $idTipoEntrenamiento = $_POST['idTipoEntrenamiento'];
    $ejercicios = trim($_POST['ejercicios']);
    $fechaCreacion = $_POST['fechaCreacion'];
    $fechaTermino = $_POST['fechaTermino'];
    $estado = $_POST['estado'];

    // Validación 1: Fecha término ≥ fecha creación
    if ($fechaTermino && $fechaTermino < $fechaCreacion) {
        $mensaje = "⚠️ La fecha de término no puede ser anterior a la fecha de creación.";
    }
    // Validación 2: Cliente activo
    elseif (!clienteActivo($rutCliente)) { // necesitas crear esta función en clientes.php
        $mensaje = "⚠️ El cliente seleccionado está inactivo y no puede recibir rutinas.";
    }
    // Crear rutina
    elseif (crearRutina($rutCliente, $nombreRutina, $idTipoEntrenamiento, $ejercicios, $fechaCreacion, $fechaTermino, $estado)) {
        $mensaje = "✅ Rutina creada correctamente.";
    } else {
        $mensaje = "⚠️ Ya existe una rutina activa con ese nombre para este cliente.";
    }
}
?>

<h2>Crear Rutina</h2>
<?php if($mensaje) echo "<p>$mensaje</p>"; ?>

<form method="post">
    <label>Cliente:</label>
    <select name="rutCliente" required>
        <?php foreach($clientes as $c): ?>
            <option value="<?= $c['rutCliente'] ?>"><?= $c['nombreCliente'] . ' ' . $c['apellidoCliente'] ?></option>
        <?php endforeach; ?>
    </select><br>

    <label>Nombre Rutina:</label>
    <input type="text" name="nombreRutina" required><br>

    <label>Tipo Entrenamiento:</label><br>
    <select name="idTipoEntrenamiento" required>
        <?php foreach($tipos as $tipo): ?>
            <option value="<?= $tipo['idTipoEntrenamiento'] ?>"><?= htmlspecialchars($tipo['nombre']) ?></option>
        <?php endforeach; ?>
    </select><br><br>

    <label>Ejercicios:</label>
    <textarea name="ejercicios"></textarea><br>

    <label>Fecha Creación:</label>
    <input type="date" name="fechaCreacion" value="<?= date('Y-m-d') ?>" required><br>

    <label>Fecha Término:</label>
    <input type="date" name="fechaTermino"><br>

    <label>Estado:</label>
    <select name="estado">
        <option value="activa">Activa</option>
        <option value="inactiva">Inactiva</option>
    </select><br><br>

    <button type="submit">Guardar</button>
</form>
