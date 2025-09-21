<?php
require_once __DIR__ . "/../../lib/instructores.php";

if(!isset($_GET["rut"])){
    header("Location: listar.php");
    exit;
}
$rut = $_GET("rut");
$i = obtenerInstructor($rut);

if($_SERVER["REQUEST_METHOD"]=="POST"){
    $ok = editarInstructor($rut, $_POST["nombreInstructor"], $_POST["correoInstructor"],
                            $_POST["contrasena"] ?: null);
    if($ok){
        header("Location: listar.php");
        exit;
    }else{
        $mensaje = "Error al actualizar instructor";
    }
}
?>
<?php include __DIR__ . "/../../partials/header.php"; ?>

<h2>Editar Instructor</h2>
<?php if (isset($mensaje)) echo "<p>$mensaje</p>"; ?>

<form method="post">
    <label>Nombre Completo:</label>
    <input type="text" name="nombreInstructor" value="<?= $i['nombreInstructor'] ?>" required><br>

    <label>Correo Electrónico:</label>
    <input type="email" name="correoInstructor" value="<?= $i['correoInstructor'] ?>" required><br>

    <label>Contraseña (si deseas cambiarla):</label>
    <input type="password" name="contrasena"><br>

    <button type="submit">Guardar cambios</button>
</form>

<?php include __DIR__ . "/../../partials/footer.php"; ?>