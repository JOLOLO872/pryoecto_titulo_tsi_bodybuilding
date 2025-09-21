<?php
require_once __DIR__ . "/../../lib/tipoentrenamiento.php";

$id = $_GET['id'] ?? null;
if (!$id) header("Location: listar.php");

if (eliminarTipoEntrenamiento($id)) {
    header("Location: listar.php");
    exit;
} else {
    echo "Error al eliminar el tipo de entrenamiento.";
}
?>
