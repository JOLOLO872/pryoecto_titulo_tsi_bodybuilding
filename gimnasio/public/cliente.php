<?php
session_start();

// Verificar sesión y rol
if(!isset($_SESSION['usuario']) || $_SESSION['usuario']['rol'] !== 'cliente'){
    header("Location: ../login.php");
    exit;
}

require_once __DIR__ . "/../lib/evaluaciones.php";

$rutCliente = $_SESSION['usuario']['rutCliente'];

// Obtener las últimas 5 evaluaciones
$ultimasEvaluaciones = listarEvaluaciones($rutCliente);
$ultimasEvaluaciones = array_slice($ultimasEvaluaciones, 0, 5);

// Calcular promedio de IMC y % grasa
$totalIMC = 0;
$totalGrasa = 0;
$cantidad = count($ultimasEvaluaciones);

foreach ($ultimasEvaluaciones as $eval) {
    $totalIMC += $eval['imc'];
    $totalGrasa += $eval['grasaCorporal'];
}

$promedioIMC = $cantidad ? round($totalIMC / $cantidad, 2) : 0;
$promedioGrasa = $cantidad ? round($totalGrasa / $cantidad, 2) : 0;

include __DIR__ . "/../partials/header.php";
include __DIR__ . "/../partials/menu.php";
?>

<div class="container">
    <h1>Bienvenido, <?= htmlspecialchars($_SESSION['usuario']['nombreUsuario']) ?> (Cliente)</h1>
    <p>Desde aquí puedes ver tus rutinas, asistencias y evaluaciones.</p>

    <h2>Accesos rápidos</h2>
    <ul>
        <li><a class="button" href="/rutinas/listar.php">Mis Rutinas</a></li>
        <li><a class="button" href="/asistencias/listar.php">Mis Asistencias</a></li>
        <li><a class="button" href="/evaluaciones/listar.php">Mis Evaluaciones</a></li>
    </ul>

    <h2>Resumen de Evaluaciones</h2>
    <p><strong>IMC Promedio:</strong> <?= $promedioIMC ?></p>
    <p><strong>% Grasa Corporal Promedio:</strong> <?= $promedioGrasa ?>%</p>

    <h3>Últimas Evaluaciones</h3>
    <table>
        <tr>
            <th>Fecha</th>
            <th>Peso (kg)</th>
            <th>Altura (m)</th>
            <th>% Grasa</th>
            <th>IMC</th>
        </tr>
        <?php if ($cantidad === 0): ?>
            <tr><td colspan="5">No tienes evaluaciones registradas aún.</td></tr>
        <?php else: ?>
            <?php foreach ($ultimasEvaluaciones as $eval): ?>
                <tr>
                    <td><?= $eval['fechaEvaluacion'] ?></td>
                    <td><?= $eval['peso'] ?></td>
                    <td><?= $eval['altura'] ?></td>
                    <td><?= $eval['grasaCorporal'] ?></td>
                    <td><?= $eval['imc'] ?></td>
                </tr>
            <?php endforeach; ?>
        <?php endif; ?>
    </table>

    <br>
    <a href="/evaluaciones/listar.php" class="button">Ver todas mis evaluaciones</a>
</div>

<?php include __DIR__ . "/../partials/footer.php"; ?>
