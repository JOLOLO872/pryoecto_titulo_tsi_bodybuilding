<?php
session_start();
require_once '../lib/evaluaciones.php';

if (!isset($_SESSION['usuario'])) {
    header("Location: ../login.php");
    exit();
}

$rol = $_SESSION['usuario']['rol'];
if (!in_array($rol, ['administrador','instructor'])) {
    die("❌ No tienes permisos para eliminar evaluaciones.");
}

if (!isset($_GET['id'])) header("Location: listar.php");

$id = $_GET['id'];
if (eliminarEvaluacion($id)) {
    header("Location: listar.php?msg=eliminado");
    exit();
} else {
    die("❌ Error al eliminar evaluación.");
}
