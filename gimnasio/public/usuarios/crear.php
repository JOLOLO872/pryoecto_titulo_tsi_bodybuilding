<?php
include '../../includes/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombreUsuario = $_POST['nombreUsuario'];
    $contrasena = password_hash($_POST['contrasena'], PASSWORD_DEFAULT);
    $rol = $_POST['rol'];
    $rutCliente = $_POST['rutCliente'] ?? null;

    $stmt = $conn->prepare("INSERT INTO usuario (nombreUsuario, contrasena, rol, rutCliente) VALUES (?,?,?,?)");
    $stmt->bind_param("ssss", $nombreUsuario, $contrasena, $rol, $rutCliente);

    if ($stmt->execute()) {
        header("Location: listar.php");
        exit();
    } else {
        echo "Error: " . $stmt->error;
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Crear Usuario</title>
</head>
<body>
    <h1>Crear Usuario</h1>
    <form method="post">
        Nombre Usuario: <input type="text" name="nombreUsuario" required><br>
        Contraseña: <input type="password" name="contrasena" required><br>
        Rol:
        <select name="rol" required>
            <option value="administrador">Administrador</option>
            <option value="instructor">Instructor</option>
            <option value="recepcionista">Recepcionista</option>
            <option value="cliente">Cliente</option>
        </select><br>
        RUT Cliente (si aplica): <input type="text" name="rutCliente"><br>
        <button type="submit">Guardar</button>
    </form>
</body>
</html>
