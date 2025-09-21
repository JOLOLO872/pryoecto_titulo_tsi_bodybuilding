<?php
session_start();

// Verificar sesión y rol
if(!isset($_SESSION['usuario']) || $_SESSION['usuario']['rol'] !== 'instructor'){
    header("Location: ../login.php");
    exit;
}

require_once __DIR__ . "/../lib/instructores.php";
require_once __DIR__ . "/../lib/evaluaciones.php";

$rutInstructor = $_SESSION['usuario']['rutCliente'] ?? null; // tu usuario de instructor debe tener su rut aquí

// Obtener historial de clientes asignados
$clientesAsignados = historialClientesInstructor($rutInstructor);

// Obtener evaluaciones de esos clientes
$evaluaciones = [];
foreach($clientesAsignados as $cliente){
    $evals = listarEvaluaciones($cliente['rutCliente']);
    $evaluaciones = array_merge($evaluaciones, $evals);
}

// Calcular promedio IMC y % grasa
$totalIMC = 0;
$totalGrasa = 0;
$cantidad = count($evaluaciones);

foreach ($evaluaciones as $eval) {
    $totalIMC += $eval['imc'];
    $totalGrasa += $eval['grasaCorporal'];
}

$promedioIMC = $cantidad ? round($totalIMC / $cantidad, 2) : 0;
$promedioGrasa = $cantidad ? round($totalGrasa / $cantidad, 2) : 0;

include __DIR__ . "/../partials/header.php";
include __DIR__ . "/../partials/menu.php";
?>

<div class="container">
    <h1>Bienvenido, <?= htmlspecialchars($_SESSION['usuario']['nombreUsuario']) ?> (Instructor)</h1>
    <p>Desde aquí puedes gestionar tus clientes y sus evaluaciones.</p>

    <h2>Clientes Asignados</h2>
    <ul>
        <?php foreach($clientesAsignados as $cliente): ?>
            <li>
                <?= htmlspecialchars($cliente['nombreCliente'] . ' ' . $cliente['apellidoCliente']) ?>
                - Membresía: <?= htmlspecialchars($cliente['nombreMembresia'] ?? '-') ?>
                - Plan: <?= htmlspecialchars($cliente['nombrePlan'] ?? '-') ?>
            </li>
        <?php endforeach; ?>
        <?php if (empty($clientesAsignados)) echo "<li>No tienes clientes asignados.</li>"; ?>
    </ul>

    <h2>Resumen de Evaluaciones</h2>
    <p><strong>IMC Promedio:</strong> <?= $promedioIMC ?></p>
    <p><strong>% Grasa Corporal Promedio:</strong> <?= $promedioGrasa ?>%</p>

    <h3>Últimas Evaluaciones</h3>
    <table>
        <tr>
            <th>Cliente</th>
            <th>Fecha</th>
            <th>Peso (kg)</th>
            <th>Altura (m)</th>
            <th>% Grasa</th>
            <th>IMC</th>
        </tr>
        <?php if ($cantidad === 0): ?>
            <tr><td colspan="6">No hay evaluaciones registradas aún.</td></tr>
        <?php else: ?>
            <?php foreach ($evaluaciones as $eval): ?>
                <tr>
                    <td><?= htmlspecialchars($eval['rutCliente']) ?></td>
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
    <a href="/evaluaciones/listar.php" class="button">Ver todas las evaluaciones</a>
</div>

<?php include __DIR__ . "/../partials/footer.php"; ?>
