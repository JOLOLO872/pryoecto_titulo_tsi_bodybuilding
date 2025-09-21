<?php
require_once __DIR__ . "/../../lib/asignaciones.php";
require_once __DIR__ . "/../../lib/clientes.php";
require_once __DIR__ . "/../../lib/instructores.php";

// Validar que se recibió el ID
if (!isset($_GET['id'])) {
    header("Location: listar.php");
    exit;
}

$id = (int) $_GET['id'];
$asignacion = obtenerAsignacion($id);

if (!$asignacion) {
    die("Asignación no encontrada.");
}

$clientes = listarClientes();
$instructores = listarInstructores();
$mensaje = '';

if ($_SERVER['REQUEST_METHOD'] === "POST") {
    $nuevoCliente = $_POST['rutCliente'];
    $nuevoInstructor = $_POST['rutInstructor'];
    $nuevaFecha = $_POST['fechaAsignacion'];

    $ok = editarAsignacion($id, $nuevoCliente, $nuevoInstructor, $nuevaFecha);

    if ($ok) {
        $mensaje = "<p style='color:green;'>✅ Asignación actualizada correctamente.</p>";
        $asignacion = obtenerAsignacion($id); // recargar datos
    } else {
        $mensaje = "<p style='color:red;'>⚠️ Error: ya existe una asignación con el mismo cliente, instructor y fecha.</p>";
    }
}
?>
<?php include __DIR__ . "/../../partials/header.php"; ?>

<h2>Editar Asignación #<?= htmlspecialchars($id) ?></h2>

<?php if (!empty($mensaje)) echo $mensaje; ?>

<form method="post">
    <label>Cliente:</label>
    <select name="rutCliente" required>
        <?php foreach ($clientes as $c): ?>
            <option value="<?= $c['rutCliente'] ?>" <?= $c['rutCliente'] === $asignacion['rutCliente'] ? 'selected' : '' ?>>
                <?= $c['nombreCliente'] . " " . $c['apellidoCliente'] ?> (<?= $c['rutCliente'] ?>)
            </option>
        <?php endforeach; ?>
    </select><br>

    <label>Instructor:</label>
    <select name="rutInstructor" required>
        <?php foreach ($instructores as $i): ?>
            <option value="<?= $i['rutInstructor'] ?>" <?= $i['rutInstructor'] === $asignacion['rutInstructor'] ? 'selected' : '' ?>>
                <?= $i['nombreInstructor'] ?> (<?= $i['rutInstructor'] ?>)
            </option>
        <?php endforeach; ?>
    </select><br>

    <label>Fecha de Asignación:</label>
    <input type="date" name="fechaAsignacion" value="<?= htmlspecialchars($asignacion['fechaAsignacion']) ?>" required><br>

    <button type="submit">Guardar cambios</button>
    <a href="listar.php">← Volver al listado</a>
</form>

<?php include __DIR__ . "/../../partials/footer.php"; ?>
