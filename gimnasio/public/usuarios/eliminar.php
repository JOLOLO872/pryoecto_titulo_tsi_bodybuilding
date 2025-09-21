<?php
include '../../includes/db.php';

$id = $_GET['id'];
$stmt = $conn->prepare("DELETE FROM usuario WHERE idUsuario=?");
$stmt->bind_param("i", $id);
$stmt->execute();

header("Location: listar.php");
exit();
?>
