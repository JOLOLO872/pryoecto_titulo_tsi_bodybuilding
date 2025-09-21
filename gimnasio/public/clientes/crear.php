<?php
require_once __DIR__ . "/../../lib/clientes.php";

if($_SERVER["REQUEST_METHOD"] == "POST"){
    $ok = crearCliente($_POST["rutCliente"], $_POST["nombreCliente"], $_POST["apellidoCliente"],
                                            $_POST["sexo"], $_POST["telefono"], $_POST["correoElectronico"]);
    $mensaje = $ok ? " ✅ Cliente Registrado Correctamente." : " ❌ Error al registrar cliente";

}
?>

<?php include __DIR__ . "/../../partials/header.php"; ?>

<h2> Registrar Cliente </h2>

<?php if(isset($mensaje)) echo "<p>$mensaje</p>"; ?>

<form method="post">
    <label>RUT:</label>
    <input type="text" name="rutCliente" required><br>
    <label>Nombre:</label>
    <input type="text" name="nombreCliente" required> <br>
    <label>Apellido:</label>
    <input type="text" name="apellidoCliente" required> <br>
    <label>Sexo:</label>
    <select name="sexo" required>
        <option value="M">Masculino</option>
        <option value="F">Femenino</option>
        <option value="O">Otro</option>
    </select><br>
    <label>Telefono:</label>
    <input type="text" name="telefono"><br>
    <label>Correo</label>
    <input type="email" name= "correoElectronico" required><br>
    <button type="submit">Registrar</button>
</form>

<?php include __DIR__ . "/../../partials/footer.php"; ?>