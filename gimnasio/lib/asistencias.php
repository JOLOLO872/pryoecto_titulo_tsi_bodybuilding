<?php
require_once __DIR__ . "/../config/config.php";

//listar las asistencia
function listarAsistencias(){
    global $conn;
    $sql = "SELECT a.idAsistencia, a.rutCliente, c.nombreCliente, c.apellidoCliente,
        a.fechaIngreso, a.horaSalida, a.duracionMinutos
        from asistencia a
        join cliente c on a.rutCliente=c.rutCliente
        order by a.fechaIngreso DESC";
    $result = $conn->query($sql);
    return $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
}

//obtener asistencia por id

function obtenerAsistencia($id){
    global $conn;
    $stmt = $conn->prepare("SELECT * FROM asistencia where idAsistencia =?");
    $stmt->bind_param("i",$id);
    $stmt->execute();
    return $stmt->get_result()->fetch_assoc();
}
// Crear asistencia
function crearAsistencia($rutCliente, $fechaIngreso, $horaSalida){
    global $conn;

    // Validar cliente existente
    $stmtCheck = $conn->prepare("SELECT COUNT(*) as total FROM cliente WHERE rutCliente = ?");
    $stmtCheck->bind_param("s", $rutCliente);
    $stmtCheck->execute();
    $result = $stmtCheck->get_result()->fetch_assoc();
    if($result['total'] == 0) return false;

    // Validar fechas
    if(strtotime($horaSalida) <= strtotime($fechaIngreso)) return false;

    // Calcular duración en minutos
    $duracion = (strtotime($horaSalida) - strtotime($fechaIngreso)) / 60;

    $stmt = $conn->prepare("INSERT INTO asistencia (rutCliente, fechaIngreso, horaSalida, duracionMinutos) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("sssi", $rutCliente, $fechaIngreso, $horaSalida, $duracion);
    return $stmt->execute();
}

// Editar asistencia
function editarAsistencia($id, $rutCliente, $fechaIngreso, $horaSalida){
    global $conn;

    // Validaciones iguales que crear
    $stmtCheck = $conn->prepare("SELECT COUNT(*) as total FROM cliente WHERE rutCliente = ?");
    $stmtCheck->bind_param("s", $rutCliente);
    $stmtCheck->execute();
    $result = $stmtCheck->get_result()->fetch_assoc();
    if($result['total'] == 0) return false;

    if(strtotime($horaSalida) <= strtotime($fechaIngreso)) return false;

    $duracion = (strtotime($horaSalida) - strtotime($fechaIngreso)) / 60;

    $stmt = $conn->prepare("UPDATE asistencia SET rutCliente=?, fechaIngreso=?, horaSalida=?, duracionMinutos=? WHERE idAsistencia=?");
    $stmt->bind_param("sssii", $rutCliente, $fechaIngreso, $horaSalida, $duracion, $id);
    return $stmt->execute();
}

// Eliminar asistencia
function eliminarAsistencia($id){
    global $conn;
    $stmt = $conn->prepare("DELETE FROM asistencia WHERE idAsistencia=?");
    $stmt->bind_param("i", $id);
    return $stmt->execute();
}
?>
