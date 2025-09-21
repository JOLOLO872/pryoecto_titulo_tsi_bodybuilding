<?php
require_once __DIR__ . "/../../lib/clientes.php";

if(!isset($_GET["rut"])){
    header("Location: listar.php");
    exit;
}

$rut = $_GET["rut"];
$cliente = obtenerCliente($rut);

if(!$cliente){
    die("❌ Cliente no encontrado");
}

if($_SERVER["REQUEST_METHOD"] == "POST"){
    if(isset($_POST["confirmar"]) && $_POST["confirmar"] == "si"){
        $ok = eliminarCliente($rut);
        if($ok){
            header("Location: listar.php");
            exit;
        }else{
            $mensaje = "❌ Error al eliminar el cliente.";
        }
    }else{
        header("Location: listar.php");
        exit;
    }
}
?>
<?php include __DIR__ . "/../../partials/header.php"; ?>
<h2>Eliminar Cliente</h2>
<p>¿Estás seguro que deseas eliminar al cliente <strong><?=$cliente['nombreCliente'] .  "  " . $cliente['apellidoCliente'] ?> </strong> (RUT: <?= $cliente['rutCliente'] ?>)?</p>


<?php if (isset($mensaje)) echo "<p>$mensaje</p>"; ?>

<form method="post">
    <button type="submit" name="confirmar" value="si">✅ Sí, eliminar</button>
     <button type="submit" name="confirmar" value="no">❌ No, cancelar</button>
</form>

<?php include __DIR__ . "/../../partials/footer.php"; ?>