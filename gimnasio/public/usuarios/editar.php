<?php
include '../../includes/db.php';

$id = $_GET['id'];
$stmt = $conn->prepare("SELECT * FROM usuario WHERE idUsuario=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$usuario = $stmt->get_result()->fetch_assoc();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombreUsuario = $_POST['nombreUsuario'];
    $rol = $_POST['rol'];
    $rutCliente = $_POST['rutCliente'] ?? null;

    if (!empty($_POST['contrasena'])) {
        $contrasena = password_hash($_POST['contrasena'], PASSWORD_DEFAULT);
        $stmtUpdate = $conn->prepare("UPDATE usuario SET nombreUsuario=?, contrasena=?, rol=?, rutCliente=? WHERE idUsuario=?");
        $stmtUpdate->bind_param("ssssi", $nombreUsuario, $contrasena, $rol, $rutCliente, $id);
    } else {
        $stmtUpdate = $conn->prepare("UPDATE usuario SET nombreUsuario=?, rol=?, rutCliente=? WHERE idUsuario=?");
        $stmtUpdate->bind_param("sssi", $nombreUsuario, $rol, $rutCliente, $id);
    }

    if ($stmtUpdate->execute()) {
        header("Location: listar.php");
        exit();
    } else {
        echo "Error: " . $stmtUpdate->error;
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Usuario</title>
</head>
<body>
    <h1>Editar Usuario</h1>
    <form method="post">
        Nombre Usuario: <input type="text" name="nombreUsuario" value="<?= $usuario['nombreUsuario'] ?>" required><br>
        Nueva Contraseña: <input type="password" name="contrasena"> (dejar vacío para no cambiar)<br>
        Rol:
        <select name="rol" required>
            <option value="administrador" <?= $usuario['rol']=='administrador'?'selected':'' ?>>Administrador</option>
            <option value="instructor" <?= $usuario['rol']=='instructor'?'selected':'' ?>>Instructor</option>
            <option value="recepcionista" <?= $usuario['rol']=='recepcionista'?'selected':'' ?>>Recepcionista</option>
            <option value="cliente" <?= $usuario['rol']=='cliente'?'selected':'' ?>>Cliente</option>
        </select><br>
        RUT Cliente: <input type="text" name="rutCliente" value="<?= $usuario['rutCliente'] ?>"><br>
        <button type="submit">Actualizar</button>
    </form>
</body>
</html>
