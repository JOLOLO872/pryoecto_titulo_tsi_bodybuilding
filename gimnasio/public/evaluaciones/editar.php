<?php
session_start();
require_once '../lib/evaluaciones.php';
require_once '../lib/clientes.php';

if (!isset($_SESSION['usuario'])) {
    header("Location: ../login.php");
    exit();
}

$rol = $_SESSION['usuario']['rol'];
if (!in_array($rol, ['administrador','instructor'])) {
    die("❌ No tienes permisos para editar evaluaciones.");
}

if (!isset($_GET['id'])) header("Location: listar.php");

$id = $_GET['id'];
$evaluacion = obtenerEvaluacion($id);
if (!$evaluacion) die("❌ Evaluación no encontrada.");

$clientes = listarClientes();
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $rutCliente = $_POST['rutCliente'];
    $fecha = $_POST['fecha'];
    $peso = floatval($_POST['peso']);
    $altura = floatval($_POST['altura']);
    $grasaCorporal = floatval($_POST['grasa']);
    $observaciones = trim($_POST['observaciones']);
    $imc = ($altura > 0) ? round($peso / ($altura * $altura), 2) : 0;

    if (editarEvaluacion($id, $rutCliente, $fecha, $peso, $altura, $grasaCorporal, $imc, $observaciones)) {
        header("Location: listar.php?msg=editado");
        exit();
    } else {
        $error = "❌ Error al actualizar evaluación.";
    }
}
?>

<?php include '../partials/header.php'; ?>
<h2>Editar Evaluación</h2>
<?php if($error) echo "<p class='mensaje error'>$error</p>"; ?>

<form method="POST">
    <label>Cliente:</label><br>
    <select name="rutCliente" required>
        <?php foreach($clientes as $c): ?>
            <option value="<?= $c['rutCliente'] ?>" <?= $c['rutCliente']==$evaluacion['rutCliente']?'selected':'' ?>>
                <?= $c['nombreCliente'] ?> <?= $c['apellidoCliente'] ?> (<?= $c['rutCliente'] ?>)
            </option>
        <?php endforeach; ?>
    </select><br><br>

    <label>Fecha:</label><br>
    <input type="date" name="fecha" value="<?= $evaluacion['fechaEvaluacion'] ?>" required><br><br>

    <label>Peso (kg):</label><br>
    <input type="number" step="0.01" name="peso" value="<?= $evaluacion['peso'] ?>" required><br><br>

    <label>Altura (m):</label><br>
    <input type="number" step="0.01" name="altura" value="<?= $evaluacion['altura'] ?>" required><br><br>

    <label>% Grasa Corporal:</label><br>
    <input type="number" step="0.01" name="grasa" value="<?= $evaluacion['grasaCorporal'] ?>" required><br><br>

    <label>Observaciones:</label><br>
    <textarea name="observaciones" rows="4" cols="50"><?= $evaluacion['observaciones'] ?></textarea><br><br>

    <button type="submit">Guardar Cambios</button>
</form>
<a href="listar.php">← Volver al listado</a>
<?php include '../partials/footer.php'; ?>
