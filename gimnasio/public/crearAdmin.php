<?php
// Archivo temporal para crear un usuario administrador
require_once __DIR__ . "/../config/config.php";

$usuario = "admin"; // o el nombre que uno kiera
$clave = password_hash("12345", PASSWORD_DEFAULT);
$rol = "administrador";

//Verificar admin si existe o no

$sql = "SELECT idUsuario FROM usuario WHERE nombreUsuario = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $usuario );
$stmt->execute();
$stmt->store_result();

if($stmt->num_rows > 0){
    echo "El Usuario '$usuario' ya existe en la base de datos.";
}else{
    $sql ="INSERT INTO usuario (nombreUsuario, contrasena, rol) Values (?, ?,?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sss", $usuario, $clave, $rol);
    $stmt->execute();
    echo "Usuario administrador creado con éxito.";
}


