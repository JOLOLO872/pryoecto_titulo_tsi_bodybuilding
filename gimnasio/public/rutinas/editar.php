<?php
session_start();
include_once __DIR__ . "/../../lib/rutinas.php";
include_once __DIR__ . "/../../lib/clientes.php";
include_once __DIR__ . "/../../lib/tipoentrenamiento.php";

// Validar rol
if (!isset($_SESSION['usuario']) || $_SESSION['usuario']['rol'] !== 'instructor') {
    echo "⚠️ No tienes permisos para editar rutinas.";
    exit;
}

$idRutina = $_GET['id'] ?? null;
if (!$idRutina) header("Location: listar.php");

$rutina = obtenerRutina($idRutina);
if (!$rutina) die("Rutina no encontrada.");

$clientes = listarClientes();
$tipos = listarTiposEntrenamiento();
$mensaje = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $rutCliente = $_POST['rutCliente'];
    $nombreRutina = trim($_POST['nombreRutina']);
    $idTipoEntrenamiento = $_POST['idTipoEntrenamiento'];
    $ejercicios = trim($_POST['ejercicios']);
    $fechaCreacion = $_POST['fechaCreacion'];
    $fechaTermino = $_POST['fechaTermino'];
    $estado = $_POST['estado'];

    // Validación 1: Fecha término ≥ fecha creación
    if ($fechaTermino && $fechaTermino < $fechaCreacion) {
        $mensaje = "⚠️ La fecha de término no puede ser anterior a la fecha de creación.";
    }
    // Validación 2: Cliente activo
    elseif (!clienteActivo($rutCliente)) {
        $mensaje = "⚠️ El cliente seleccionado está inactivo y no puede recibir rutinas.";
    }
    // Editar rutina
    elseif (editarRutina($idRutina, $rutCliente, $nombreRutina, $idTipoEntrenamiento, $ejercicios, $fechaCreacion, $fechaTermino, $estado)) {
        $mensaje = "✅ Rutina actualizada correctamente.";
        $rutina = obtenerRutina($idRutina); // refrescar datos
    } else {
        $mensaje = "⚠️ Ya existe una rutina activa con ese nombre para este cliente.";
    }
}
?>

<h2>Editar Rutina</h2>
<?php if($mensaje) echo "<p>$mensaje</p>"; ?>

<form method="post">
    <label>Cliente:</label>
    <select name="rutCliente" required>
        <?php foreach($clientes as $c): ?>
            <option value="<?= $c['rutCliente'] ?>" <?= $rutina['rutCliente']==$c['rutCliente']?'selected':'' ?>>
                <?= $c['nombreCliente'] . ' ' . $c['apellidoCliente'] ?>
            </option>
        <?php endforeach; ?>
    </select><br>

    <label>Nombre Rutina:</label>
    <input type="text" name="nombreRutina" value="<?= htmlspecialchars($rutina['nombreRutina']) ?>" required><br>

    <label>Tipo Entrenamiento:</label><br>
    <select name="idTipoEntrenamiento" required>
        <?php foreach($tipos as $tipo): ?>
            <option value="<?= $tipo['idTipoEntrenamiento'] ?>" <?= $rutina['idTipoEntrenamiento']==$tipo['idTipoEntrenamiento']?'selected':'' ?>>
                <?= htmlspecialchars($tipo['nombre']) ?>
            </option>
        <?php endforeach; ?>
    </select><br><br>

    <label>Ejercicios:</label>
    <textarea name="ejercicios"><?= htmlspecialchars($rutina['ejercicios']) ?></textarea><br>

    <label>Fecha Creación:</label>
    <input type="date" name="fechaCreacion" value="<?= $rutina['fechaCreacion'] ?>" required><br>

    <label>Fecha Término:</label>
    <input type="date" name="fechaTermino" value="<?= $rutina['fechaTermino'] ?>"><br>

    <label>Estado:</label>
    <select name="estado">
        <option value="activa" <?= $rutina['estado']=='activa'?'selected':'' ?>>Activa</option>
        <option value="inactiva" <?= $rutina['estado']=='inactiva'?'selected':'' ?>>Inactiva</option>
    </select><br><br>

    <button type="submit">Actualizar</button>
</form>
