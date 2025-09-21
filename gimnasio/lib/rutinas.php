<?php
require_once __DIR__ . "/../config/config.php";

// Crear rutina y validar duplicado
function crearRutina($rutCliente, $nombreRutina, $idTipoEntrenamiento, $ejercicios, $fechaCreacion, $fechaTermino, $estado){
    global $conn;

    // Validar duplicado: misma rutina activa del mismo cliente
    $sqlCheck = "SELECT COUNT(*) as total FROM rutina WHERE rutCliente=? AND nombreRutina=? AND estado='activa'";
    $stmt = $conn->prepare($sqlCheck);
    $stmt->bind_param("ss", $rutCliente, $nombreRutina);
    $stmt->execute();
    $result = $stmt->get_result()->fetch_assoc();
    if($result['total'] > 0) return false;

    $stmt = $conn->prepare("INSERT INTO rutina (rutCliente, nombreRutina, idTipoEntrenamiento, ejercicios, fechaCreacion, fechaTermino, estado)
                            VALUES (?,?,?,?,?,?,?)");
    $stmt->bind_param("ssissss", $rutCliente, $nombreRutina, $idTipoEntrenamiento, $ejercicios, $fechaCreacion, $fechaTermino, $estado);
    return $stmt->execute();                
}

// Listar todas las rutinas (para instructores)
function listarRutinas(){
    global $conn;
    $sql = "SELECT r.idRutina, r.nombreRutina, r.ejercicios, r.fechaCreacion, r.fechaTermino, r.estado,
                   c.nombre AS nombreCliente, c.apellido AS apellidoCliente, t.nombre AS tipoEntrenamiento
            FROM rutina r
            JOIN cliente c ON r.rutCliente = c.rutCliente
            JOIN tipoentrenamiento t ON r.idTipoEntrenamiento = t.idTipoEntrenamiento";
    $result = $conn->query($sql);
    return $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
}

// Listar rutinas de un cliente
function listarRutinasPorCliente($rutCliente){
    global $conn;
    $sql = "SELECT r.idRutina, r.nombreRutina, r.ejercicios, r.fechaCreacion, r.fechaTermino, r.estado,
                   c.nombre AS nombreCliente, c.apellido AS apellidoCliente, t.nombre AS tipoEntrenamiento
            FROM rutina r
            JOIN cliente c ON r.rutCliente = c.rutCliente
            JOIN tipoentrenamiento t ON r.idTipoEntrenamiento = t.idTipoEntrenamiento
            WHERE r.rutCliente=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $rutCliente);
    $stmt->execute();
    return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
}

// Obtener una rutina por ID
function obtenerRutina($idRutina){
    global $conn;
    $stmt = $conn->prepare("SELECT * FROM rutina WHERE idRutina=?");
    $stmt->bind_param("i", $idRutina);
    $stmt->execute();
    return $stmt->get_result()->fetch_assoc();
}

// Editar rutina y validar duplicado
function editarRutina($idRutina, $rutCliente, $nombreRutina, $idTipoEntrenamiento, $ejercicios, $fechaCreacion, $fechaTermino, $estado){
    global $conn;

    // Validar duplicado excluyendo la rutina actual
    $sqlCheck = "SELECT COUNT(*) as total FROM rutina WHERE rutCliente=? AND nombreRutina=? AND estado='activa' AND idRutina<>?";
    $stmt = $conn->prepare($sqlCheck);
    $stmt->bind_param("ssi", $rutCliente, $nombreRutina, $idRutina);
    $stmt->execute();
    $result = $stmt->get_result()->fetch_assoc();
    if($result['total'] > 0) return false;

    // Actualizar
    $stmt=$conn->prepare("UPDATE rutina
                        SET rutCliente=?, nombreRutina=?, idTipoEntrenamiento=?, ejercicios=?, fechaCreacion=?, fechaTermino=?, estado=?
                        WHERE idRutina=?");
    $stmt->bind_param("ssissssi", $rutCliente, $nombreRutina, $idTipoEntrenamiento, $ejercicios, $fechaCreacion, $fechaTermino, $estado, $idRutina);
    return $stmt->execute();
}

// Eliminar rutina
function eliminarRutina($idRutina){
    global $conn;
    $stmt = $conn->prepare("DELETE FROM rutina WHERE idRutina=?");
    $stmt->bind_param("i", $idRutina);
    return $stmt->execute();
}
//verificar si el cliente esta activo
function clienteActivo($rutCliente) {
    global $conn;
    $stmt = $conn->prepare("SELECT estado FROM cliente WHERE rutCliente=?");
    $stmt->bind_param("s", $rutCliente);
    $stmt->execute();
    $result = $stmt->get_result()->fetch_assoc();
    return isset($result['estado']) && $result['estado'] === 'activo';
}
?>
