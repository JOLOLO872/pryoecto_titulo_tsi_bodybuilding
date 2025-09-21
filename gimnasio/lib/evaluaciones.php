<?php
require_once __DIR__ . "/../config/config.php";
require_once __DIR__ ."/clientes.php";



//calculamos el imc automatic

function calcularIMC($peso, $altura){
    if($altura <=0) return ;
    return round($peso / ($altura * $altura),2);
}


// Listar todas las evaluaciones
function listarEvaluaciones($rutCliente = null) {
    global $conn;
    if($rutCliente) {
        $stmt = $conn->prepare("SELECT * FROM evaluacion WHERE rutCliente=? ORDER BY fechaEvaluacion DESC");
        $stmt->bind_param("s", $rutCliente);
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    } else {
        $result = $conn->query("SELECT * FROM evaluacion ORDER BY fechaEvaluacion DESC");
        return $result->fetch_all(MYSQLI_ASSOC);
    }
}

// Obtener evaluación por ID
function obtenerEvaluacion($id){
    global $conn;
    $stmt = $conn->prepare("SELECT * FROM evaluacion WHERE idEvaluacion = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    return $stmt->get_result()->fetch_assoc();
}

// Crear evaluación
function crearEvaluacion($rutCliente, $fechaEvaluacion, $peso, $altura, $grasaCorporal, $imc, $observaciones){
    global $conn;
   //verificamos q el clientes si exista

   if(!clienteExiste($rutCliente)){
    return ["El cliente no existe"];
   }

   //validacion

   $errores = [];
   if($peso <=0) $errores[] = "Peso invalido";
   if($altura <=0) $errores[] = "Altura Invalida";
   if($grasaCorporal < 0 || $grasaCorporal >100) $errores[]= "Porcentaje de grasa corporal invalido";
   if(!empty($errores)) return $errores;
    
   $imc = calcularIMC($peso, $altura);

   $stmt = $conn ->prepare("INSERT INTO evaluacion)
        (rutCliente, fechaEvaluacion, peso, altura, grasaCorporal, imc, observaciones) 
        VALUES (?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssdddds", $rutCliente, $fechaEvaluacion, $peso, $altura, $grasaCorporal, $imc, $observaciones);

    if($stmt->execute()){
        return true;
    } else {
        return ["Error al crear evaluación: " . $stmt->error];
    }
}



// Editar evaluación
function editarEvaluacion($id, $rutCliente, $fechaEvaluacion, $peso, $altura, $grasaCorporal, $observaciones){
    global $conn;

    // Verificar que el cliente exista
    if(!clienteExiste($rutCliente)){
        return ["El cliente no existe"];
    }

    // Validaciones básicas
    $errores = [];
    if($peso <= 0) $errores[] = "Peso inválido";
    if($altura <= 0) $errores[] = "Altura inválida";
    if($grasaCorporal < 0 || $grasaCorporal > 100) $errores[] = "Porcentaje de grasa corporal inválido";
    if(!empty($errores)) return $errores;

    $imc = calcularIMC($peso, $altura);

    $stmt = $conn->prepare("UPDATE evaluacion SET 
        rutCliente=?, fechaEvaluacion=?, peso=?, altura=?, grasaCorporal=?, imc=?, observaciones=? 
        WHERE idEvaluacion=?");
    $stmt->bind_param("ssddddsi", $rutCliente, $fechaEvaluacion, $peso, $altura, $grasaCorporal, $imc, $observaciones, $id);

    if($stmt->execute()){
        return true;
    } else {
        return ["Error al editar evaluación: " . $stmt->error];
    }
}

// Eliminar evaluación
function eliminarEvaluacion($id){
    global $conn;
    $stmt = $conn->prepare("DELETE FROM evaluacion WHERE idEvaluacion = ?");
    $stmt->bind_param("i", $id);
    if($stmt->execute()){
        return true;
    } else {
        return ["Error al eliminar evaluación: " . $stmt->error];
    }
}
