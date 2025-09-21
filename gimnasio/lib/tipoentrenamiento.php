<?php
require_once __DIR__ . "/../config/config.php";

// Listar todos los tipos de entrenamiento
function listarTiposEntrenamiento() {
    global $conn;
    $sql = "SELECT idTipoEntrenamiento, nombre FROM tipoentrenamiento";
    $result = $conn->query($sql);
    return $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
}

// Obtener un tipo por ID
function obtenerTipoEntrenamiento($id) {
    global $conn;
    $stmt = $conn->prepare("SELECT * FROM tipoentrenamiento WHERE idTipoEntrenamiento=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    return $stmt->get_result()->fetch_assoc();
}

// Crear tipo de entrenamiento con validación duplicado
function crearTipoEntrenamiento($nombre) {
    global $conn;

    // Validar duplicado
    $stmt = $conn->prepare("SELECT COUNT(*) as total FROM tipoentrenamiento WHERE nombre=?");
    $stmt->bind_param("s", $nombre);
    $stmt->execute();
    $row = $stmt->get_result()->fetch_assoc();
    if ($row['total'] > 0) return false;

    // Insertar
    $stmt = $conn->prepare("INSERT INTO tipoentrenamiento (nombre) VALUES (?)");
    $stmt->bind_param("s", $nombre);
    return $stmt->execute();
}

// Editar tipo de entrenamiento con validación duplicado
function editarTipoEntrenamiento($id, $nombre) {
    global $conn;

    // Validar duplicado excluyendo el actual
    $stmt = $conn->prepare("SELECT COUNT(*) as total FROM tipoentrenamiento WHERE nombre=? AND idTipoEntrenamiento<>?");
    $stmt->bind_param("si", $nombre, $id);
    $stmt->execute();
    $row = $stmt->get_result()->fetch_assoc();
    if ($row['total'] > 0) return false;

    // Actualizar
    $stmt = $conn->prepare("UPDATE tipoentrenamiento SET nombre=? WHERE idTipoEntrenamiento=?");
    $stmt->bind_param("si", $nombre, $id);
    return $stmt->execute();
}

// Eliminar tipo de entrenamiento
function eliminarTipoEntrenamiento($id) {
    global $conn;
    $stmt = $conn->prepare("DELETE FROM tipoentrenamiento WHERE idTipoEntrenamiento=?");
    $stmt->bind_param("i", $id);
    return $stmt->execute();
}
?>
