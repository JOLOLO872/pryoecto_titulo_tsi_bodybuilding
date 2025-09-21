<?php
require_once __DIR__ . "/../config/config.php";

// Listar todas las asignaciones con nombres
function listarAsignacionesConNombres() {
    global $conn;
    $sql = "SELECT a.idAsignacion, a.fechaAsignacion,
                   c.rutCliente, c.nombreCliente, c.apellidoCliente,
                   i.rutInstructor, i.nombreInstructor
            FROM asignacion a
            JOIN cliente c ON a.rutCliente = c.rutCliente
            JOIN instructor i ON a.rutInstructor = i.rutInstructor";
    $result = $conn->query($sql);
    return $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
}

// Obtener una sola asignación
function obtenerAsignacion($id) {
    global $conn;
    $stmt = $conn->prepare("SELECT * FROM asignacion WHERE idAsignacion=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    return $stmt->get_result()->fetch_assoc();
}

// Crear asignación con validación de duplicado
function crearAsignacion($rutCliente, $rutInstructor, $fechaAsignacion) {
    global $conn;

    // 1️⃣ Verificar duplicado
    $sqlCheck = "SELECT COUNT(*) as total 
                 FROM asignacion 
                 WHERE rutCliente = ? AND rutInstructor = ? AND fechaAsignacion = ?";
    $stmt = $conn->prepare($sqlCheck);
    $stmt->bind_param("sss", $rutCliente, $rutInstructor, $fechaAsignacion);
    $stmt->execute();
    $row = $stmt->get_result()->fetch_assoc();
    if ($row['total'] > 0) return false;

    // 2️⃣ Insertar si no existe
    $stmt = $conn->prepare("INSERT INTO asignacion (rutCliente, rutInstructor, fechaAsignacion) VALUES (?,?,?)");
    $stmt->bind_param("sss", $rutCliente, $rutInstructor, $fechaAsignacion);
    return $stmt->execute();
}

// Editar asignación con validación de duplicado
function editarAsignacion($id, $rutCliente, $rutInstructor, $fechaAsignacion) {
    global $conn;

    // Verificar duplicado excluyendo la actual
    $sqlCheck = "SELECT COUNT(*) as total
                 FROM asignacion
                 WHERE rutCliente = ? AND rutInstructor = ? AND fechaAsignacion = ? AND idAsignacion != ?";
    $stmt = $conn->prepare($sqlCheck);
    $stmt->bind_param("sssi", $rutCliente, $rutInstructor, $fechaAsignacion, $id);
    $stmt->execute();
    $row = $stmt->get_result()->fetch_assoc();
    if ($row['total'] > 0) return false;

    // Actualizar
    $sql = "UPDATE asignacion
            SET rutCliente = ?, rutInstructor = ?, fechaAsignacion = ?
            WHERE idAsignacion = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sssi", $rutCliente, $rutInstructor, $fechaAsignacion, $id);
    return $stmt->execute();
}

// Eliminar asignación
function eliminarAsignacion($id) {
    global $conn;
    $stmt = $conn->prepare("DELETE FROM asignacion WHERE idAsignacion=?");
    $stmt->bind_param("i", $id);
    return $stmt->execute();
}

//filtrado
function obtenerAsignacionesFiltradas($rutCliente = '', $rutInstructor = '', $fecha = '', $orderBy = 'a.fechaAsignacion', $orderDir = 'ASC', $limit = 10, $offset = 0) {
    global $conn;

    $sql = "SELECT a.idAsignacion, a.fechaAsignacion,
                   c.rutCliente, c.nombreCliente, c.apellidoCliente,
                   i.rutInstructor, i.nombreInstructor
            FROM asignacion a
            JOIN cliente c ON a.rutCliente = c.rutCliente
            JOIN instructor i ON a.rutInstructor = i.rutInstructor
            WHERE 1=1";

    $params = [];
    $tipos = '';

    if (!empty($rutCliente)) {
        $sql .= " AND a.rutCliente = ?";
        $params[] = $rutCliente;
        $tipos .= 's';
    }

    if (!empty($rutInstructor)) {
        $sql .= " AND a.rutInstructor = ?";
        $params[] = $rutInstructor;
        $tipos .= 's';
    }

    if (!empty($fecha)) {
        $sql .= " AND a.fechaAsignacion = ?";
        $params[] = $fecha;
        $tipos .= 's';
    }

    // Validar columnas de orden seguras
    $allowedColumns = ['a.fechaAsignacion', 'c.nombreCliente', 'i.nombreInstructor'];
    if (!in_array($orderBy, $allowedColumns)) $orderBy = 'a.fechaAsignacion';
    $orderDir = strtoupper($orderDir) === 'DESC' ? 'DESC' : 'ASC';

    $sql .= " ORDER BY $orderBy $orderDir LIMIT ? OFFSET ?";
    $params[] = $limit;
    $params[] = $offset;
    $tipos .= 'ii';

    $stmt = $conn->prepare($sql);
    $stmt->bind_param($tipos, ...$params);
    $stmt->execute();
    return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
}

// Función para contar total de registros filtrados (para paginación)
function contarAsignacionesFiltradas($rutCliente = '', $rutInstructor = '', $fecha = '') {
    global $conn;

    $sql = "SELECT COUNT(*) AS total
            FROM asignacion a
            JOIN cliente c ON a.rutCliente = c.rutCliente
            JOIN instructor i ON a.rutInstructor = i.rutInstructor
            WHERE 1=1";

    $params = [];
    $tipos = '';

    if (!empty($rutCliente)) {
        $sql .= " AND a.rutCliente = ?";
        $params[] = $rutCliente;
        $tipos .= 's';
    }

    if (!empty($rutInstructor)) {
        $sql .= " AND a.rutInstructor = ?";
        $params[] = $rutInstructor;
        $tipos .= 's';
    }

    if (!empty($fecha)) {
        $sql .= " AND a.fechaAsignacion = ?";
        $params[] = $fecha;
        $tipos .= 's';
    }

    $stmt = $conn->prepare($sql);
    if ($params) $stmt->bind_param($tipos, ...$params);
    $stmt->execute();
    $result = $stmt->get_result()->fetch_assoc();
    return $result['total'];
}
