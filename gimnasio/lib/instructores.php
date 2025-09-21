<?php
require_once __DIR__ . "/../config/config.php";

// Validar correo, contraseña y datos del instructor
function validarInstructor($rut, $nombre, $correo, $contrasena = null) {
    $errores = [];

    // RUT
    if(!preg_match("/^[0-9]+[0-9Kk]{1}$/", $rut)){
        $errores[] = "RUT inválido";
    }

    // Nombre
    if(empty($nombre) || strlen($nombre) > 50){
        $errores[] = "Nombre inválido";
    }

    // Correo
    if(!filter_var($correo, FILTER_VALIDATE_EMAIL)){
        $errores[] = "Correo inválido";
    }

    // Contraseña (opcional en edición)
    if($contrasena !== null && strlen($contrasena) < 6){
        $errores[] = "Contraseña debe tener al menos 6 caracteres";
    }

    return $errores;
}

// Crear instructor (solo admin)
function crearInstructor($rutInstructor, $nombreInstructor, $correoInstructor, $contrasena, $rol) {
    global $conn;

    if($rol !== 'admin'){
        return ["Permiso denegado: solo admin puede crear instructores"];
    }

    $errores = validarInstructor($rutInstructor, $nombreInstructor, $correoInstructor, $contrasena);
    if(!empty($errores)){
        return $errores;
    }

    $hash = password_hash($contrasena, PASSWORD_DEFAULT);
    $sql="INSERT INTO instructor (rutInstructor, nombreInstructor, correoInstructor, contrasena)
          VALUES (?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssss", $rutInstructor, $nombreInstructor, $correoInstructor, $hash);

    if($stmt->execute()){
        return true;
    } else {
        return ["Error al crear instructor: ".$stmt->error];
    }
}

// Listar instructores
function listarInstructores(){
    global $conn;
    $sql = "SELECT rutInstructor, nombreInstructor, correoInstructor FROM instructor";
    $result= $conn->query($sql);
    return $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
}

// Obtener instructor por RUT
function obtenerInstructor($rutInstructor){
    global $conn;
    $sql = "SELECT * FROM instructor WHERE rutInstructor = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $rutInstructor);
    $stmt->execute();
    return $stmt->get_result()->fetch_assoc();
}

// Editar instructor
function editarInstructor($rutInstructor, $nombreInstructor, $correoInstructor, $contrasena = null){
    global $conn;

    $errores = validarInstructor($rutInstructor, $nombreInstructor, $correoInstructor, $contrasena);
    if(!empty($errores)){
        return $errores;
    }

    if($contrasena){
        $hash = password_hash($contrasena, PASSWORD_DEFAULT);
        $sql="UPDATE instructor
              SET nombreInstructor = ?, correoInstructor = ?, contrasena = ?
              WHERE rutInstructor = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssss", $nombreInstructor, $correoInstructor, $hash, $rutInstructor);
    } else {
        $sql = "UPDATE instructor
                SET nombreInstructor = ?, correoInstructor = ?
                WHERE rutInstructor = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sss", $nombreInstructor, $correoInstructor, $rutInstructor);
    }

    if($stmt->execute()){
        return true;
    } else {
        return ["Error al editar instructor: ".$stmt->error];
    }
}

// Eliminar instructor (solo admin)
function eliminarInstructor($rutInstructor, $rol){
    if($rol !== 'admin'){
        return ["Permiso denegado: solo admin puede eliminar instructores"];
    }

    global $conn;
    $sql = "DELETE FROM instructor WHERE rutInstructor = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $rutInstructor);
    if($stmt->execute()){
        return true;
    } else {
        return ["Error al eliminar instructor: ".$stmt->error];
    }
}

// Asignar instructor a cliente 
function asignarInstructorACliente($rutCliente, $rutInstructor){
    global $conn;

    // Validar existencia del cliente y del instructor
    $stmt = $conn->prepare("SELECT COUNT(*) as total FROM cliente WHERE rutCliente=?");
    $stmt->bind_param("s", $rutCliente);
    $stmt->execute();
    $clienteExiste = $stmt->get_result()->fetch_assoc()['total'] > 0;

    $stmt = $conn->prepare("SELECT COUNT(*) as total FROM instructor WHERE rutInstructor=?");
    $stmt->bind_param("s", $rutInstructor);
    $stmt->execute();
    $instructorExiste = $stmt->get_result()->fetch_assoc()['total'] > 0;

    if(!$clienteExiste || !$instructorExiste){
        return ["Cliente o instructor no existen"];
    }

    // Asignar
    $sql = "UPDATE cliente SET rutInstructor=? WHERE rutCliente=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ss", $rutInstructor, $rutCliente);

    if($stmt->execute()){
        return true;
    } else {
        return ["Error al asignar instructor: ".$stmt->error];
    }
}

// Obtener historial de clientes asignados a un instructor
function historialClientesInstructor($rutInstructor){
    global $conn;
    $sql = "SELECT c.rutCliente, c.nombreCliente, c.apellidoCliente, m.nombreMembresia, p.nombrePlan
            FROM cliente c
            LEFT JOIN membresia m ON c.idMembresia = m.idMembresia
            LEFT JOIN plan p ON c.idPlan = p.idPlan
            WHERE c.rutInstructor=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $rutInstructor);
    $stmt->execute();
    return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
}
