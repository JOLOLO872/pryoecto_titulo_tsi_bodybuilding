<?php
require_once __DIR__ . "/../config/config.php";

// Listar todos los usuarios
function listarUsuarios() {
    global $conn;
    $sql = "SELECT idUsuario, nombreUsuario, contrasena, rol, rutCliente FROM usuario";
    $result = $conn->query($sql);
    return $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
}

// Obtener usuario por ID
function obtenerUsuario($id) {
    global $conn;
    $stmt = $conn->prepare("SELECT * FROM usuario WHERE idUsuario = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    return $stmt->get_result()->fetch_assoc();
}

// Obtener usuario por nombre de usuario (para login)
function obtenerUsuarioPorNombre($nombreUsuario) {
    global $conn;
    $stmt = $conn->prepare("SELECT * FROM usuario WHERE nombreUsuario = ?");
    $stmt->bind_param("s", $nombreUsuario);
    $stmt->execute();
    return $stmt->get_result()->fetch_assoc();
}

// Crear usuario con contraseña hasheada
function crearUsuario($nombreUsuario, $contrasena, $rol, $rutCliente = null) {
    global $conn;

    // Verificar nombreUsuario único
    $stmtCheck = $conn->prepare("SELECT COUNT(*) as total FROM usuario WHERE nombreUsuario = ?");
    $stmtCheck->bind_param("s", $nombreUsuario);
    $stmtCheck->execute();
    $result = $stmtCheck->get_result()->fetch_assoc();
    if($result['total'] > 0) return false;

    // Validar rol
    $rolesValidos = ['administrador','instructor','recepcionista','cliente'];
    if(!in_array($rol, $rolesValidos)) return false;

    // Hashear contraseña
    $hash = password_hash($contrasena, PASSWORD_DEFAULT);

    $stmt = $conn->prepare("INSERT INTO usuario (nombreUsuario, contrasena, rol, rutCliente) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $nombreUsuario, $hash, $rol, $rutCliente);
    return $stmt->execute();
}

// Editar usuario (sin cambiar contraseña)
function editarUsuario($id, $nombreUsuario, $rol, $rutCliente = null) {
    global $conn;
    $stmt = $conn->prepare("UPDATE usuario SET nombreUsuario=?, rol=?, rutCliente=? WHERE idUsuario=?");
    $stmt->bind_param("sssi", $nombreUsuario, $rol, $rutCliente, $id);
    return $stmt->execute();
}

// Cambiar contraseña
function cambiarContrasena($id, $nuevaContrasena) {
    global $conn;
    $hash = password_hash($nuevaContrasena, PASSWORD_DEFAULT);
    $stmt = $conn->prepare("UPDATE usuario SET contrasena=? WHERE idUsuario=?");
    $stmt->bind_param("si", $hash, $id);
    return $stmt->execute();
}

// Eliminar usuario
function eliminarUsuario($id) {
    global $conn;
    $stmt = $conn->prepare("DELETE FROM usuario WHERE idUsuario=?");
    $stmt->bind_param("i",$id);
    return $stmt->execute();
}
?>
