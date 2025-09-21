<?php
require_once __DIR__ . "/../config/config.php";

// Crear plan con validación de nombre único
function crearPlan($tipo, $duracion, $valor){
    global $conn;

    // Validar duplicado
    $sqlCheck = "SELECT COUNT(*) as total FROM plan WHERE tipoPlan=?";
    $stmt = $conn->prepare($sqlCheck);
    $stmt->bind_param("s",$tipo);
    $stmt->execute();
    $res = $stmt->get_result()->fetch_assoc();
    if($res['total']>0) return false;

    $sql = "INSERT INTO plan (tipoPlan, duracion, valor) VALUES (?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sid",$tipo,$duracion,$valor);
    return $stmt->execute();
}

// Listar planes
function listarPlanes(){
    global $conn;
    $res = $conn->query("SELECT * FROM plan");
    return $res ? $res->fetch_all(MYSQLI_ASSOC) : [];
}

// Obtener plan
function obtenerPlan($id){
    global $conn;
    $stmt = $conn->prepare("SELECT * FROM plan WHERE idPlan=?");
    $stmt->bind_param("i",$id);
    $stmt->execute();
    return $stmt->get_result()->fetch_assoc();
}

// Editar plan con validación de duplicado
function editarPlan($id, $tipo, $duracion, $valor){
    global $conn;
    $sqlCheck = "SELECT COUNT(*) as total FROM plan WHERE tipoPlan=? AND idPlan<>?";
    $stmt = $conn->prepare($sqlCheck);
    $stmt->bind_param("si",$tipo,$id);
    $stmt->execute();
    $res = $stmt->get_result()->fetch_assoc();
    if($res['total']>0) return false;

    $stmt = $conn->prepare("UPDATE plan SET tipoPlan=?, duracion=?, valor=? WHERE idPlan=?");
    $stmt->bind_param("sidi",$tipo,$duracion,$valor,$id);
    return $stmt->execute();
}

// Eliminar plan solo si no tiene membresías
function eliminarPlan($id){
    global $conn;

    $stmt = $conn->prepare("SELECT COUNT(*) as total FROM membresia WHERE idPlan=?");
    $stmt->bind_param("i",$id);
    $stmt->execute();
    $res = $stmt->get_result()->fetch_assoc();
    if($res['total']>0) return false;

    $stmt = $conn->prepare("DELETE FROM plan WHERE idPlan=?");
    $stmt->bind_param("i",$id);
    return $stmt->execute();
}
?>
