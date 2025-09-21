<?php
session_start();
include_once __DIR__ . "/../../lib/rutinas.php";

// Solo instructores
if (!isset($_SESSION['usuario']) || $_SESSION['usuario']['rol'] !== 'instructor') {
    echo "⚠️ No tienes permisos para eliminar rutinas.";
    exit;
}

$idRutina = $_GET['id'] ?? null;
if(!$idRutina) { echo "ID no definido."; exit; }

if(eliminarRutina($idRutina)){
    header("Location: listar.php");
    exit;
} else {
    echo "Error al eliminar la rutina.";
}
