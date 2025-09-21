<?php
require_once __DIR__ . "/../../lib/planes.php";
if(!isset($_GET["id"])) header("Location: listar.php");

$id = $_GET["id"];
$plan = obtenerPlan($id);
if(!$plan) die("❌ Plan no encontrado.");

$mensaje = '';
if($_SERVER["REQUEST_METHOD"]=="POST"){
    if(isset($_POST["confirmar"]) && $_POST["confirmar"]=="sí"){
        $ok = eliminarPlan($id);
        if($ok) header("Location: listar.php");
        else $mensaje = "❌ No se puede eliminar: hay membresías activas asociadas.";
    } else {
        header("Location: listar.php");
    }
}

include __DIR__ . "/../../partials/header.php";
?>

<h2>Eliminar Plan</h2>
<p>¿Deseas eliminar el plan <strong><?= $plan['tipoPlan'] ?></strong> (ID: <?= $plan['idPlan'] ?>)?</p>
<?php if($mensaje) echo "<p>$mensaje</p>"; ?>

<form method="post">
<button type="submit" name="confirmar" value="sí">✅ Sí, eliminar</button>
<button type="submit" name="confirmar" value="no">❌ No, cancelar</button>
</form>

<?php include __DIR__ . "/../../partials/footer.php"; ?>
