<?php
session_start();
require_once __DIR__ . "/../../lib/asistencias.php";
require_once __DIR__ . "/../../lib/clientes.php";

if(!isset($_SESSION['usuario'])) {
    header("Location: ../../login.php");
    exit;
}

if(!isset($_GET['id'])) header("Location: listar.php");

$id = $_GET['id'];
$a = obtenerAsistencia($id);
$clientes = listarClientes();
$mensaje = '';

if($_SERVER['REQUEST_METHOD']==='POST'){
    $ok = editarAsistencia($id, $_POST['rutCliente'], $_POST['fechaIngreso'], $_POST['horaSalida']);
    $mensaje = $ok ? "✅ Asistencia actualizada correctamente." : "❌ Error al actualizar asistencia.";
}

include __DIR__ . "/../../partials/header.php";
include __DIR__ . "/../../partials/menu.php";
?>

<h2>Editar Asistencia</h2>
<?php if($mensaje) echo "<p>$mensaje</p>"; ?>

<form method="post">
    <label>Cliente:</label>
    <select name="rutCliente" required>
        <?php foreach($clientes as $c): ?>
            <option value="<?= $c['rutCliente'] ?>" <?= $c['rutCliente']==$a['rutCliente']?'selected':'' ?>>
                <?= htmlspecialchars($c['nombreCliente']." ".$c['apellidoCliente']) ?>
            </option>
        <?php endforeach; ?>
    </select><br>

    <label>Fecha Ingreso:</label>
    <input type="datetime-local" name="fechaIngreso" value="<?= date('Y-m-d\TH:i', strtotime($a['fechaIngreso'])) ?>" required><br>

    <label>Hora Salida:</label>
    <input type="datetime-local" name="horaSalida" value="<?= date('Y-m-d\TH:i', strtotime($a['horaSalida'])) ?>" required><br><br>

    <button type="submit">Guardar cambios</button>
</form>

<?php include __DIR__ . "/../../partials/footer.php"; ?>
