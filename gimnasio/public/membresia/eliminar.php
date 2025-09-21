<?php
require_once __DIR__ . "/../../lib/membresia.php";

if(!isset($_GET["id"])) header("Location: listar.php");
$id = $_GET["id"];
$m = obtenerMembresia($id);
if(!$m) die("❌ Membresía no encontrada.");

$mensaje = '';
if($_SERVER["REQUEST_METHOD"]=="POST"){
    if(isset($_POST["confirmar"]) && $_POST["confirmar"]=="sí"){
        $ok = eliminarMembresia($id);
        if($ok) header("Location: listar.php");
        else $mensaje = "❌ Error al eliminar membresía.";
    } else {
        header("Location: listar.php");
    }
}

include __DIR__ . "/../../partials/header.php";
?>

<h2>Eliminar Membresía</h2>
<p>¿Deseas eliminar la membresía del cliente <strong><?= $m['rutCliente'] ?></strong> con el plan <strong><?= $m['idPlan'] ?></strong>?</p>
<?php if($mensaje) echo "<p>$mensaje</p>"; ?>

<form method="post">
    <button type="submit" name="confirmar" value="sí">✅ Sí, eliminar</button>
    <button type="submit" name="confirmar" value="no">❌ No, cancelar</button>
</form>

<?php include __DIR__ . "/../../partials/footer.php"; ?>
