<?php
require_once __DIR__ . "/../../lib/planes.php";
$mensaje = '';

if($_SERVER["REQUEST_METHOD"]=="POST"){
    $ok = crearPlan($_POST["tipoPlan"], $_POST["duracion"], $_POST["valor"]);
    $mensaje = $ok ? "✅ Plan registrado correctamente." : "❌ Error: tipo de plan duplicado.";
}

include __DIR__ . "/../../partials/header.php";
?>

<h2>Registrar Plan</h2>
<?php if($mensaje) echo "<p>$mensaje</p>"; ?>

<form method="post">
<label>Tipo de Plan:</label>
<input type="text" name="tipoPlan" required><br>
<label>Duración (meses):</label>
<input type="number" name="duracion" required><br>
<label>Valor:</label>
<input type="number" step="0.01" name="valor" required><br><br>
<button type="submit">Registrar</button>
</form>

<?php include __DIR__ . "/../../partials/footer.php"; ?>
