<?php
require_once __DIR__ . "/../../lib/tipoentrenamiento.php";
$mensaje = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = trim($_POST['nombre']);
    if (!$nombre) {
        $mensaje = "⚠️ El nombre no puede estar vacío.";
    } elseif (crearTipoEntrenamiento($nombre)) {
        header("Location: listar.php");
        exit;
    } else {
        $mensaje = "⚠️ Ya existe un tipo de entrenamiento con ese nombre.";
    }
}

include __DIR__ . "/../../partials/header.php";
?>

<h2>Crear Tipo de Entrenamiento</h2>
<?php if($mensaje) echo "<p>$mensaje</p>"; ?>
<form method="post">
    <label>Nombre:</label><br>
    <input type="text" name="nombre" required><br><br>
    <button type="submit">Guardar</button>
    <a href="listar.php">← Volver</a>
</form>

<?php include __DIR__ . "/../../partials/footer.php"; ?>
