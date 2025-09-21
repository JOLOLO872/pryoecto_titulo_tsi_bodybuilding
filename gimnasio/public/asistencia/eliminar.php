<?php
session_start();
require_once __DIR__ . "/../../lib/asistencias.php";

if(!isset($_SESSION['usuario'])) {
    header("Location: ../../login.php");
    exit;
}

if(!isset($_GET['id'])) header("Location: listar.php");

$id = $_GET['id'];
$a = obtenerAsistencia($id);
$mensaje = '';

if($_SERVER['REQUEST_METHOD']==='POST'){
    if(isset($_POST['confirmar']) && $_POST['confirmar']==='sí'){
        $ok = eliminarAsistencia($id);
        if($ok) header("Location: listar.php");
        else $mensaje = "❌ Error al eliminar asistencia.";
    } else {
        header("Location: listar.php");
    }
}

include __DIR__ . "/../../partials/header.php";
include __DIR__ . "/../../partials/menu.php";
?>

<h2>Eliminar Asistencia</h2>
<p>¿Seguro que deseas eliminar la asistencia del cliente <strong><?= htmlspecialchars($a['rutCliente']) ?></strong> del día <strong><?= $a['fechaIngreso'] ?></strong>?</p>
<?php if($mensaje) echo "<p>$mensaje</p>"; ?>

<form method="post">
    <button type="submit" name="confirmar" value="sí">✅ Sí, eliminar</button>
    <button type="submit" name="confirmar" value="no">❌ No, cancelar</button>
</form>

<?php include __DIR__ . "/../../partials/footer.php"; ?>
