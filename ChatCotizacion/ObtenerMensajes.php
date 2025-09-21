<?php
session_start();
require '../ConexionDB.php';

if (!isset($_SESSION['id'])) {
    header('HTTP/1.1 401 Unauthorized');
    die(json_encode(['error' => 'Debes iniciar sesión.']));
}

$usuario_id = $_SESSION['id'];
$producto_id = $_GET['producto_id'] ?? null;
$ultimo_id = $_GET['ultimo_id'] ?? 0;

if (!$producto_id) {
    header('HTTP/1.1 400 Bad Request');
    die(json_encode(['error' => 'ID de producto requerido.']));
}

// Obtener información del producto
$sql_producto = "SELECT vendedor FROM productos WHERE id_producto = ?";
$stmt_producto = $conn->prepare($sql_producto);
$stmt_producto->bind_param("i", $producto_id);
$stmt_producto->execute();
$result_producto = $stmt_producto->get_result();

if ($result_producto->num_rows === 0) {
    header('HTTP/1.1 404 Not Found');
    die(json_encode(['error' => 'Producto no encontrado.']));
}

$producto = $result_producto->fetch_assoc();
$vendedor_id = $producto['vendedor'];

// Verificar que el usuario tiene permiso para ver este chat
if ($usuario_id != $vendedor_id) {
    // Para clientes: verificar que han participado en este chat
    $sql_verificar = "SELECT 1 FROM chat WHERE producto_id = ? AND (remitente_id = ? OR destinatario_id = ?) LIMIT 1";
    $stmt_verificar = $conn->prepare($sql_verificar);
    $stmt_verificar->bind_param("iii", $producto_id, $usuario_id, $usuario_id);
    $stmt_verificar->execute();
    $result_verificar = $stmt_verificar->get_result();
    
    if ($result_verificar->num_rows === 0) {
        header('HTTP/1.1 403 Forbidden');
        die(json_encode(['error' => 'No tienes permiso para ver este chat.']));
    }
}

// Consulta optimizada para obtener mensajes en ambas direcciones
$sql = "
    SELECT id, mensaje, fecha_hora, remitente_id
    FROM chat
    WHERE producto_id = ?
      AND ((remitente_id = ? AND destinatario_id = ?) OR 
           (remitente_id = ? AND destinatario_id = ?))
      AND id > ?
    ORDER BY fecha_hora ASC
";

// Bind parameters según si es vendedor o cliente
if ($usuario_id == $vendedor_id) {
    // Vendedor viendo chat con cliente (necesita cliente_id)
    $cliente_id = $_GET['cliente_id'] ?? null;
    if (!$cliente_id) {
        header('HTTP/1.1 400 Bad Request');
        die(json_encode(['error' => 'ID de cliente requerido para vendedores.']));
    }
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("iiiiii", $producto_id, $vendedor_id, $cliente_id, $cliente_id, $vendedor_id, $ultimo_id);
} else {
    // Cliente viendo chat con vendedor
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("iiiiii", $producto_id, $usuario_id, $vendedor_id, $vendedor_id, $usuario_id, $ultimo_id);
}

$stmt->execute();
$result = $stmt->get_result();

$mensajes = [];
while ($row = $result->fetch_assoc()) {
    $mensajes[] = $row;
}

header('Content-Type: application/json');
echo json_encode($mensajes);
?>