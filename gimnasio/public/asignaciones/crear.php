<?php
require_once __DIR__ . "/../../lib/asignaciones.php";
require_once __DIR__ . "/../../lib/clientes.php";
require_once __DIR__ . "/../../lib/instructores.php";

$clientes = listarClientes();
$instructores = listarInstructores();
$mensaje = '';

if($_SERVER["REQUEST_METHOD"] == "POST"){
    $ok = crearAsignacion($_POST["rutCliente"], $_POST["rutInstructor"], $_POST["fechaAsignacion"]);
    $mensaje = $ok ? " Asignación creada correctamente." : " Error: ya existe una asignación con los mismos datos.";
}
include __DIR__ . "/../../partials/header.php";
?>

<h2>Crear Asignación</h2>
<?php if($mensaje) echo "<p>$mensaje</p>"; ?>

<form method="post">
    <label>Cliente:</label>
    <select name="rutCliente" required>
        <?php foreach($clientes as $c): ?>
        <option value="<?= $c['rutCliente'] ?>"><?= $c['nombreCliente'] . ' ' . $c['apellidoCliente'] ?> (<?= $c['rutCliente'] ?>)</option>
        <?php endforeach; ?>
    </select><br>

    <label>Instructor:</label>
    <select name="rutInstructor" required>
        <?php foreach($instructores as $i): ?>
        <option value="<?= $i['rutInstructor'] ?>"><?= $i['nombreInstructor'] ?> (<?= $i['rutInstructor'] ?>)</option>
        <?php endforeach; ?>
    </select><br>

    <label>Fecha Asignación:</label>
    <input type="date" name="fechaAsignacion" value="<?= date('Y-m-d') ?>" required><br>

    <button type="submit">Guardar Asignación</button>
    <a href="listar.php">← Volver</a>
</form>
<?php include __DIR__ . "/../../partials/footer.php"; ?>
