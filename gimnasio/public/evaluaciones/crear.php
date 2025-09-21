<?php
session_start();
require_once '../lib/evaluaciones.php';

if (!isset($_SESSION['usuario'])) {
    header("Location: ../login.php");
    exit();
}

$rol = $_SESSION['usuario']['rol'];
$rutClienteSesion = $_SESSION['usuario']['rutCliente'] ?? null;

// Obtener evaluaciones según rol
if($rol === 'cliente') {
    // Solo sus propias evaluaciones
    $evaluaciones = listarEvaluaciones($rutClienteSesion);
} else {
    // Administrador o instructor ven todas
    $evaluaciones = listarEvaluaciones();
}

?>

<?php include '../partials/header.php'; ?>
<h2>Listado de Evaluaciones</h2>

<?php if(isset($_GET['msg'])): ?>
    <p class="mensaje exito">
        <?php
        switch($_GET['msg']){
            case 'creado': echo "✅ Evaluación creada correctamente."; break;
            case 'editado': echo "✅ Evaluación editada correctamente."; break;
            case 'eliminado': echo "✅ Evaluación eliminada correctamente."; break;
        }
        ?>
    </p>
<?php endif; ?>

<?php if(in_array($rol,['administrador','instructor'])): ?>
    <a href="crear.php">➕ Crear nueva evaluación</a>
<?php endif; ?>
<br><br>

<table>
    <tr>
        <th>ID</th>
        <th>Cliente</th>
        <th>Fecha</th>
        <th>Peso</th>
        <th>Altura</th>
        <th>% Grasa</th>
        <th>IMC</th>
        <?php if(in_array($rol,['administrador','instructor'])) echo "<th>Acciones</th>"; ?>
    </tr>
    <?php foreach($evaluaciones as $eval): ?>
        <tr>
            <td><?= $eval['id'] ?></td>
            <td><?= $eval['rutCliente'] ?></td>
            <td><?= $eval['fechaEvaluacion'] ?></td>
            <td><?= $eval['peso'] ?></td>
            <td><?= $eval['altura'] ?></td>
            <td><?= $eval['grasaCorporal'] ?></td>
            <td><?= $eval['imc'] ?></td>
            <?php if(in_array($rol,['administrador','instructor'])): ?>
                <td>
                    <a href="editar.php?id=<?= $eval['id'] ?>">✏️ Editar</a> |
                    <a href="eliminar.php?id=<?= $eval['id'] ?>" onclick="return confirm('¿Seguro que deseas eliminar esta evaluación?');">🗑️ Eliminar</a>
                </td>
            <?php endif; ?>
        </tr>
    <?php endforeach; ?>
</table>

<a href="../dashboard.php">← Volver al Dashboard</a>
<?php include '../partials/footer.php'; ?>
