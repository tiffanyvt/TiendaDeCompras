<?php
session_start();
require '../ConexionDB.php';

// Verificación de sesión y rol
if (!isset($_SESSION['id'])) {
    header('HTTP/1.1 403 Forbidden');
    die(json_encode(['error' => 'Debes iniciar sesión.']));
}

// Obtener rol desde la base de datos
$sql_rol = "SELECT rol_id FROM usuarios WHERE id = ?";
$stmt_rol = $conn->prepare($sql_rol);
$stmt_rol->bind_param("i", $_SESSION['id']);
$stmt_rol->execute();
$result_rol = $stmt_rol->get_result();

if ($result_rol->num_rows === 0) {
    header('HTTP/1.1 403 Forbidden');
    die(json_encode(['error' => 'Usuario no encontrado.']));
}

$usuario = $result_rol->fetch_assoc();

// Verificar que sea vendedor (rol_id = 3)
if ($usuario['rol_id'] != 3) {
    header('HTTP/1.1 403 Forbidden');
    die(json_encode(['error' => 'Acceso restringido a vendedores.']));
}

$vendedor_id = $_SESSION['id'];
$producto_id = $_GET['producto_id'] ?? null;
$cliente_id = $_GET['cliente_id'] ?? null;
$ultimo_id = $_GET['ultimo_id'] ?? 0;

// Validar parámetros
if (!$producto_id || !$cliente_id) {
    header('HTTP/1.1 400 Bad Request');
    die(json_encode(['error' => 'Parámetros incompletos.']));
}

// Verificar que el vendedor tiene permiso para ver este chat
$sql_verificar = "SELECT 1 FROM productos WHERE id_producto = ? AND vendedor = ?";
$stmt_verificar = $conn->prepare($sql_verificar);
$stmt_verificar->bind_param("ii", $producto_id, $vendedor_id);
$stmt_verificar->execute();

if ($stmt_verificar->get_result()->num_rows === 0) {
    header('HTTP/1.1 403 Forbidden');
    die(json_encode(['error' => 'No tienes permiso para ver este chat.']));
}

// Obtener mensajes del chat específico
$sql = "SELECT id, mensaje, fecha_hora, remitente_id 
        FROM chat 
        WHERE producto_id = ? 
          AND ((remitente_id = ? AND destinatario_id = ?) 
               OR (remitente_id = ? AND destinatario_id = ?))
          AND id > ?
        ORDER BY fecha_hora ASC";
$stmt = $conn->prepare($sql);
$stmt->bind_param("iiiiii", $producto_id, $vendedor_id, $cliente_id, $cliente_id, $vendedor_id, $ultimo_id);
$stmt->execute();
$result = $stmt->get_result();

$mensajes = [];
while ($row = $result->fetch_assoc()) {
    $mensajes[] = $row;
}

header('Content-Type: application/json');
echo json_encode($mensajes);
?>