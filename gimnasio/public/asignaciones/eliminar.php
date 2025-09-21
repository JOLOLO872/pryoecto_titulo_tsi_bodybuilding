<?php
require_once __DIR__ . "/../../lib/asignaciones.php";

if(!isset($_GET['id'])){
    header("Location: listar.php");
    exit;
}

$id = (int) $_GET['id'];
$ok = eliminarAsignacion($id);

if($ok){
    header("Location: listar.php");
    exit;
}else{
    echo " Error al eliminar la asignación.";
}
