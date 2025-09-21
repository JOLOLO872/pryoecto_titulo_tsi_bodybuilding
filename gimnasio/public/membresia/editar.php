<?php
require_once __DIR__ . "/../../lib/membresia.php";
require_once __DIR__ . "/../../lib/clientes.php";
require_once __DIR__ . "/../../lib/planes.php";

if(!isset($_GET["id"])) header("Location: listar.php");

$id = $_GET["id"];
$m = obtenerMembresia($id);
if(!$m) die("❌ Membresía no encontrada.");

$clientes = listarClientes();
$planes = listarPlanes();
$mensaje = '';

if($_SERVER["REQUEST_METHOD"]=="POST"){
    $ok = editarMembresia($id, $_POST["rutCliente"], $_POST["idPlan"], $_POST["fechaInicio"], $_POST["fechaTermino"], $_POST["estado"]);
    if($ok) header("Location: listar.php");
    else $mensaje = "❌ Error: duplicado activo o datos inválidos.";
}

include __DIR__ . "/../../partials/header.php";
?>

<h2>Editar Membresía</h2>
<?php if($mensaje) echo "<p>$mensaje</p>"; ?>

<form method="post">
    <label>Cliente:</label>
    <select name="rutCliente" required>
        <?php foreach($clientes as $c): ?>
            <option value="<?= $c['rutCliente'] ?>" <?= $c['rutCliente']==$m['rutCliente']?'selected':'' ?>>
                <?= $c['nombreCliente']." ".$c['apellidoCliente'] ?>
            </option>
        <?php endforeach; ?>
    </select><br>

    <label>Plan:</label>
    <select name="idPlan" required>
        <?php foreach($planes as $p): ?>
            <option value="<?= $p['idPlan'] ?>" <?= $p['idPlan']==$m['idPlan']?'selected':'' ?>>
                <?= $p['tipoPlan'] ?>
            </option>
        <?php endforeach; ?>
    </select><br>

    <label>Fecha Inicio:</label>
    <input type="datetime-local" name="fechaInicio" value="<?= date('Y-m-d\TH:i', strtotime($m['fechaInicio'])) ?>" required><br>
    <label>Fecha Término:</label>
    <input type="datetime-local" name="fechaTermino" value="<?= date('Y-m-d\TH:i', strtotime($m['fechaTermino'])) ?>" required><br>

    <label>Estado:</label>
    <select name="estado" required>
        <option value="A" <?= $m['estado']=='A'?'selected':'' ?>>Activo</option>
        <option value="I" <?= $m['estado']=='I'?'selected':'' ?>>Inactivo</option>
        <option value="E" <?= $m['estado']=='E'?'selected':'' ?>>Expirada</option>
        <option value="N" <?= $m['estado']=='N'?'selected':'' ?>>Cancelada</option>
    </select><br><br>

    <button type="submit">Guardar cambios</button>
</form>

<?php include __DIR__ . "/../../partials/footer.php"; ?>
