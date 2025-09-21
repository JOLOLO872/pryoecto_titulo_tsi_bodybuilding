<?php
session_start();
require_once __DIR__ . "/../lib/usuarios.php"; // Librería con funciones de usuario

$mensaje = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombreUsuario = trim($_POST['nombreUsuario']);
    $contrasena    = $_POST['contrasena'];

    if (!$nombreUsuario || !$contrasena) {
        $mensaje = "⚠️ Debes ingresar usuario y contraseña.";
    } else {
        $usuario = obtenerUsuarioPorNombre($nombreUsuario);

        if ($usuario && password_verify($contrasena, $usuario['contrasena'])) {
            // Guardar sesión
            $_SESSION['usuario'] = [
                'idUsuario'     => $usuario['idUsuario'],
                'nombreUsuario' => $usuario['nombreUsuario'],
                'rol'           => $usuario['rol'],
                'rutCliente'    => $usuario['rutCliente'] ?? null
            ];

            // Redirección según rol
            switch($usuario['rol']) {
                case 'administrador': 
                    header("Location: admin.php"); 
                    break;
                case 'instructor': 
                    header("Location: instructor.php"); 
                    break;
                case 'recepcionista': 
                    header("Location: recepcionista.php"); 
                    break;
                case 'cliente': 
                    header("Location: cliente.php"); 
                    break;
                default: 
                    $mensaje = "⚠️ Rol de usuario no válido.";
                    session_destroy();
            }
            exit;
        } else {
            $mensaje = "❌ Usuario o contraseña incorrectos.";
        }
    }
}
?>

<?php include __DIR__ . "/../partials/header.php"; ?>
<?php include __DIR__ . "/../partials/menu.php"; ?>

<div class="container">
    <h2>Iniciar Sesión</h2>
    <?php if ($mensaje): ?>
        <div class="mensaje error"><?= htmlspecialchars($mensaje) ?></div>
    <?php endif; ?>
    <form method="post">
        <label>Usuario:</label><br>
        <input type="text" name="nombreUsuario" required><br><br>

        <label>Contraseña:</label><br>
        <input type="password" name="contrasena" required><br><br>

        <button type="submit">Ingresar</button>
    </form>
</div>

<?php include __DIR__ . "/../partials/footer.php"; ?>
