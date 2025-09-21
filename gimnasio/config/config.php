<?php
// config/config.php
$host = "localhost";          // Servidor (con XAMPP siempre será localhost)
$user = "root";               // Usuario por defecto en XAMPP
$pass = "";                   // En XAMPP, root no tiene contraseña (si la pones, cámbiala aquí)
$db   = "gimnasio";           // Nombre de tu base de datos

// Crear conexión usando mysqli
$conn = new mysqli($host, $user, $pass, $db);

// Verificar conexión
if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}

// Configurar charset para evitar problemas con acentos y ñ
$conn->set_charset("utf8mb4");
?>
