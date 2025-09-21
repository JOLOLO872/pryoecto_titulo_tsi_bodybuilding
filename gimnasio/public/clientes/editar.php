<?php
require_once __DIR__ . "/../../lib/clientes.php";

if(!isset($_GET["rut"])){
    header("Location: listar.php");
    exit;
}

$rut = $_GET["rut"];
$cliente = obtenerCliente($rut);

if (!$cliente){
    die("❌ Cliente no encontrado.");
}

if ($_SERVER["REQUEST_METHOD"] == "POST"){
    $ok = editarCliente($ryt, $_POST["nombreCliente"], $_POST["apellidoCliente"], 
    $_POST["sexo"], $_POST["telefono"], $_POST["correoElectronico"]);

    if($ok){
        header("Location: listar.php");
        exit;
    }else{
        $mensaje = "❌ Error al actualizar cliente.";
    }
}
?>
<?php include __DIR__ . "/../../partials/header.php"; ?>

<h2> Editar Cliente</h2>
<?php if (isset($mensaje)) echo "<p>$mensaje</p>"; ?>

<form method="post">
    <label>RUT (no editable):</label>
    <input type="text" value="<?= $cliente['rutCliente'] ?>" disabled><br>
    <label>Nombre:</label>
    <input type="text" name="nombreCliente" value="<?= $cliente['nombreCliente'] ?>" required><br>
    <label>Apellido:</label>
    <input type="text" name="apellidoCliente" value="<?= $cliente['apellidoCliente'] ?>" required><br>
    <label>Sexo:</label>
    <select name="sexo" required>
        <option value="M" <?= $cliente['sexo'] == 'M' ? 'selected' : '' ?>>Masculino</option>
        <option value="F" <?= $cliente['sexo'] == 'F' ? 'selected' : '' ?>>Femenino</option>
        <option value="O" <?= $cliente['sexo'] == 'O' ? 'selected' : '' ?>>Otro</option>
    </select><br>
    <label>Teléfono:</label>
    <input type="text" name="telefono" value="<?= $cliente['telefono'] ?>"><br>
    <label>Correo:</label>
    <input type="email" name="correoElectronico" value="<?= $cliente['correoElectronico'] ?>" required><br>
    <button type="submit">Guardar cambios</button>
</form>

<?php include __DIR__ . "/../../partials/footer.php"; ?>