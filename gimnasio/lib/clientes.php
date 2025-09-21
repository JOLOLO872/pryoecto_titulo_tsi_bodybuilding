<?php
require_once __DIR__ . "/../config/config.php";

// Función para verificar si existe el cliente
function clienteExiste($rut){
    global $conn;
    $sql = "SELECT COUNT(*) as total FROM cliente WHERE rutCliente=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $rut);
    $stmt->execute();
    $result = $stmt->get_result()->fetch_assoc();
    return $result['total'] > 0;
}

// Función para validar clientes
function validarCliente($rut, $nombre, $apellido, $sexo, $telefono, $correo){
    $errores = [];

    // RUT
    if(!preg_match("/^[0-9]+[0-9Kk]{1}$/", $rut)){
        $errores[] = "RUT inválido";
    }

    // Nombre y apellido
    if(empty($nombre) || strlen($nombre) > 40){
        $errores[] = "Nombre inválido";
    }
    if(empty($apellido) || strlen($apellido) > 40){
        $errores[] = "Apellido inválido";
    }

    // Sexo
    if(!in_array($sexo, ['M','F','O'])){
        $errores[] = "Sexo inválido";
    }

    // Teléfono
    if(!preg_match("/^[0-9]{8,15}$/", $telefono)){
        $errores[] = "Teléfono inválido";
    }

    // Correo electrónico
    if(!filter_var($correo, FILTER_VALIDATE_EMAIL)){
        $errores[] = "Correo electrónico inválido";
    }

    return $errores;
}

// Crear cliente
function crearCliente($rut, $nombre, $apellido, $sexo, $telefono, $correo){
    global $conn;

    $errores = validarCliente($rut, $nombre, $apellido, $sexo, $telefono, $correo);
    if(!empty($errores)){
        return $errores;
    }

    if(clienteExiste($rut)){
        return ["El cliente ya existe"];
    }

    $sql = "INSERT INTO cliente (rutCliente, nombreCliente, apellidoCliente, sexo, telefono, correoElectronico)
            VALUES(?,?,?,?,?,?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssssss", $rut, $nombre, $apellido, $sexo, $telefono, $correo);

    if($stmt->execute()){
        return true;
    } else {
        return ["Error al crear cliente: ".$stmt->error];
    }
}

// Listar clientes
function listarClientes(){
    global $conn;
    $sql = "SELECT rutCliente, nombreCliente, apellidoCliente, sexo, telefono, correoElectronico FROM cliente";
    $result = $conn->query($sql);
    return $result->fetch_all(MYSQLI_ASSOC);
}

// Obtener cliente por RUT
function obtenerCliente($rut){
    global $conn;
    $sql = "SELECT * FROM cliente WHERE rutCliente=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $rut);
    $stmt->execute();
    return $stmt->get_result()->fetch_assoc();
}

// Editar cliente
function editarCliente($rut, $nombre, $apellido, $sexo, $telefono, $correo){
    global $conn;

    $errores = validarCliente($rut, $nombre, $apellido, $sexo, $telefono, $correo);
    if(!empty($errores)){
        return $errores;
    }

    $sql = "UPDATE cliente
            SET nombreCliente=?, apellidoCliente=?, sexo=?, telefono=?, correoElectronico=?
            WHERE rutCliente=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssssss", $nombre, $apellido, $sexo, $telefono, $correo, $rut);

    if($stmt->execute()){
        return true;
    } else {
        return ["Error al editar cliente: ".$stmt->error];
    }
}

// Eliminar cliente
function eliminarCliente($rut){
    global $conn;
    $sql = "DELETE FROM cliente WHERE rutCliente=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $rut);

    if($stmt->execute()){
        return true;
    } else {
        return ["Error al eliminar cliente: ".$stmt->error];
    }
}
