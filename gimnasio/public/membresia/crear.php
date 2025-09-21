<?php
require_once __DIR__ . "/../../lib/membresia.php";
require_once __DIR__ . "/../../lib/clientes.php";
require_once __DIR__ . "/../../lib/planes.php";

$clientes = listarClientes();
$planes = listarPlanes();
$mensaje = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $ok = crearMembresia($_POST["rutCliente"], $_POST["idPlan"],
                          $_POST["fechaInicio"], $_POST["fechaTermino"], $_POST["estado"]);
    $mensaje = $ok ? "✅ Membresía registrada correctamente." : "❌ Error: cliente, plan inexistente o ya existe membresía activa.";
}
include __DIR__ . "/../../partials/header.php";
?>

<h2>Registrar Membresía</h2>
<?php if($mensaje) echo "<p>$mensaje</p>"; ?>

<form method="post">
    <label>Cliente:</label>
    <select name="rutCliente" required>
        <?php foreach($clientes as $c): ?>
            <option value="<?= $c['rutCliente'] ?>"><?= $c['nombreCliente']." ".$c['apellidoCliente'] ?></option>
        <?php endforeach; ?>
    </select><br>

    <label>Plan:</label>
    <select name="idPlan" required>
        <?php foreach($planes as $p): ?>
            <option value="<?= $p['idPlan'] ?>"><?= $p['tipoPlan'] ?></option>
        <?php endforeach; ?>
    </select><br>

    <label>Fecha Inicio:</label>
    <input type="datetime-local" name="fechaInicio" required><br>

    <label>Fecha Término:</label>
    <input type="datetime-local" name="fechaTermino" required><br>

    <label>Estado:</label>
    <select name="estado" required>
        <option value="A">Activo</option>
        <option value="I">Inactivo</option>
        <option value="E">Expirada</option>
        <option value="N">Cancelada</option>
    </select><br><br>

    <button type="submit">Registrar Membresía</button>
</form>

<?php include __DIR__ . "/../../partials/footer.php"; ?>
