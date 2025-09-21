<?php
require_once __DIR__ . "/../../lib/instructores.php";

if (!isset($_GET["rut"])) {
    header("Location: listar.php");
    exit;
}

$rut = $_GET["rut"];
$i = obtenerInstructor($rut);

if (!$i) {
    die("❌ Instructor no encontrado.");
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST["confirmar"]) && $_POST["confirmar"] == "sí") {
        $ok = eliminarInstructor($rut);
        if ($ok) {
            header("Location: listar.php");
            exit;
        } else {
            $mensaje = "❌ Error al eliminar instructor.";
        }
    } else {
        header("Location: listar.php");
        exit;
    }
}
?>
<?php include __DIR__ . "/../../partials/header.php"; ?>

<h2>Eliminar Instructor</h2>
<p>¿Seguro que deseas eliminar al instructor <strong><?= $i['nombreInstructor'] ?></strong>?</p>

<?php if (isset($mensaje)) echo "<p>$mensaje</p>"; ?>

<form method="post">
    <button type="submit" name="confirmar" value="sí">✅ Sí, eliminar</button>
    <button type="submit" name="confirmar" value="no">❌ No, cancelar</button>
</form>

<?php include __DIR__ . "/../../partials/footer.php"; ?>
