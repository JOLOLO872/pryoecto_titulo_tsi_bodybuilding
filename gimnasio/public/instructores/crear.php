<?php
require_once __DIR__ . "/../../lib/instructores.php";

if($_SERVER["REQUEST_METHOD"] == "POST"){
    $ok=crearInstructor($_POST["rutInstructor"], $_POST["nombreInstructor"], $_POST["correoInstructor"], $_POST["contrasena"]);
    $mensaje = $ok ? "✅ Instructor registrado correctamente." : "❌ Error al registrar instructor.";
}
?>
<?php include __DIR__ . "/../../partials/header.php"; ?>

<h2>Registrar Instructor</h2>
<?php if (isset($mensaje)) echo "<p>$mensaje</p>"; ?>

<form method="post">
    <label>RUT:</label>
    <input type="text" name="rutInstructor" required><br>

    <label>Nombre Completo:</label>
    <input type="text" name="nombreInstructor" required><br>

    <label>Correo Electrónico:</label>
    <input type="email" name="correoInstructor" required><br>

    <label>Contraseña:</label>
    <input type="password" name="contrasena" required><br>

    <button type="submit">Registrar Instructor</button>
</form>

<?php include __DIR__ . "/../../partials/footer.php"; ?>