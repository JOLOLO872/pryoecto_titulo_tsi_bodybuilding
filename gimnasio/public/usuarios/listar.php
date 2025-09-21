<?php
include '../../includes/db.php';

$result = $conn->query("SELECT * FROM usuario");
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Usuarios</title>
</head>
<body>
    <h1>Lista de Usuarios</h1>
    <a href="crear.php">Crear Usuario</a>
    <table border="1" cellpadding="5">
        <tr>
            <th>ID</th>
            <th>Nombre Usuario</th>
            <th>Rol</th>
            <th>Rut Cliente</th>
            <th>Acciones</th>
        </tr>
        <?php while($row = $result->fetch_assoc()): ?>
        <tr>
            <td><?= $row['idUsuario'] ?></td>
            <td><?= $row['nombreUsuario'] ?></td>
            <td><?= $row['rol'] ?></td>
            <td><?= $row['rutCliente'] ?></td>
            <td>
                <a href="editar.php?id=<?= $row['idUsuario'] ?>">Editar</a> | 
                <a href="eliminar.php?id=<?= $row['idUsuario'] ?>" onclick="return confirm('¿Seguro?')">Eliminar</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>
</body>
</html>
