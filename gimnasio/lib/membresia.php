<?php
require_once __DIR__ . "/../config/config.php";

// Crear membresía con validaciones
function crearMembresia($rutCliente, $idPlan, $fechaInicio, $fechaTermino, $estado){
    global $conn;

    // Validar cliente
    $sql = "SELECT COUNT(*) as total FROM cliente WHERE rutCliente=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s",$rutCliente);
    $stmt->execute();
    $res = $stmt->get_result()->fetch_assoc();
    if($res['total'] == 0) return false;

    // Validar plan
    $sql = "SELECT COUNT(*) as total FROM plan WHERE idPlan=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i",$idPlan);
    $stmt->execute();
    $res = $stmt->get_result()->fetch_assoc();
    if($res['total'] == 0) return false;

    // Evitar duplicado activo para el mismo cliente y plan
    $sqlCheck = "SELECT COUNT(*) as total FROM membresia 
                 WHERE rutCliente=? AND idPlan=? AND estado='A'";
    $stmt = $conn->prepare($sqlCheck);
    $stmt->bind_param("si",$rutCliente,$idPlan);
    $stmt->execute();
    $res = $stmt->get_result()->fetch_assoc();
    if($res['total'] > 0) return false;

    // Insertar membresía
    $sql = "INSERT INTO membresia (rutCliente, idPlan, fechaInicio, fechaTermino, estado)
            VALUES (?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sisss",$rutCliente,$idPlan,$fechaInicio,$fechaTermino,$estado);
    return $stmt->execute();
}

// Listar membresías con info de cliente y plan
function listarMembresias(){
    global $conn;
    $sql = "SELECT m.numMembresia, m.rutCliente, c.nombre AS nombreCliente, c.apellido AS apellidoCliente,
                   m.idPlan, p.tipoPlan, m.fechaInicio, m.fechaTermino, m.estado
            FROM membresia m
            JOIN cliente c ON m.rutCliente = c.rutCliente
            JOIN plan p ON m.idPlan = p.idPlan";
    $res = $conn->query($sql);
    return $res ? $res->fetch_all(MYSQLI_ASSOC) : [];
}

// Obtener membresía
function obtenerMembresia($numMembresia){
    global $conn;
    $stmt = $conn->prepare("SELECT * FROM membresia WHERE numMembresia=?");
    $stmt->bind_param("i",$numMembresia);
    $stmt->execute();
    return $stmt->get_result()->fetch_assoc();
}

// Editar membresía con validaciones
function editarMembresia($numMembresia, $rutCliente, $idPlan, $fechaInicio, $fechaTermino, $estado){
    global $conn;

    // Evitar duplicado activo
    $sqlCheck = "SELECT COUNT(*) as total FROM membresia 
                 WHERE rutCliente=? AND idPlan=? AND estado='A' AND numMembresia<>?";
    $stmt = $conn->prepare($sqlCheck);
    $stmt->bind_param("sii",$rutCliente,$idPlan,$numMembresia);
    $stmt->execute();
    $res = $stmt->get_result()->fetch_assoc();
    if($res['total']>0) return false;

    $sql="UPDATE membresia SET rutCliente=?, idPlan=?, fechaInicio=?, fechaTermino=?, estado=? 
          WHERE numMembresia=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sisssi",$rutCliente,$idPlan,$fechaInicio,$fechaTermino,$estado,$numMembresia);
    return $stmt->execute();
}

// Eliminar membresía
function eliminarMembresia($numMembresia){
    global $conn;
    $stmt = $conn->prepare("DELETE FROM membresia WHERE numMembresia=?");
    $stmt->bind_param("i",$numMembresia);
    return $stmt->execute();
}
?>
