<?php
require_once __DIR__ . "/../../lib/planes.php";
if(!isset($_GET["id"])) header("Location: listar.php");

$id = $_GET["id"];
$plan = obtenerPlan($id);
if(!$plan) die("❌ Plan no encontrado.");
$mensaje = '';

if($_SERVER["REQUEST_METHOD"]=="POST"){
    $ok = editarPlan($id,$_POST["tipoPlan"],$_POST["duracion"],$_POST["valor"]);
    if($ok) header("Location: listar.php");
    else $mensaje = "❌ Error: tipo de plan duplicado.";
}

include __DIR__ . "/../../partials/header.php";
?>

<h2>Editar Plan</h2>
<?php if($mensaje) echo "<p>$mensaje</p>"; ?>

<form method="post">
<label>ID (no editable):</label>
<input type="text" value="<?= $plan['idPlan'] ?>" disabled><br>
<label>Tipo de Plan:</label>
<input type="text" name="tipoPlan" value="<?= $plan['tipoPlan'] ?>" required><br>
<label>Duración (meses):</label>
<input type="number" name="duracion" value="<?= $plan['duracion'] ?>" required><br>
<label>Valor:</label>
<input type="number" step="0.01" name="valor" value="<?= $plan['valor'] ?>" required><br><br>
<button type="submit">Guardar cambios</button>
</form>

<?php include __DIR__ . "/../../partials/footer.php"; ?>
