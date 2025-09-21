<?php
session_start();
require '../ConexionDB.php';

if (!isset($_SESSION['id'])) {
    header('HTTP/1.1 401 Unauthorized');
    die(json_encode(['error' => 'Debes iniciar sesión.']));
}

$remitente_id = $_POST['remitente_id'] ?? null;
$destinatario_id = $_POST['destinatario_id'] ?? null;
$producto_id = $_POST['producto_id'] ?? null;
$mensaje = trim($_POST['mensaje'] ?? '');

// Validar que el remitente sea el usuario en sesión
if ($remitente_id != $_SESSION['id']) {
    header('HTTP/1.1 403 Forbidden');
    die(json_encode(['error' => 'No tienes permiso para enviar este mensaje.']));
}

if (!$producto_id || !$destinatario_id || empty($mensaje)) {
    header('HTTP/1.1 400 Bad Request');
    die(json_encode(['error' => 'Datos incompletos.']));
}

// Verificar que el producto existe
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

// Validar destinatario
if ($remitente_id == $vendedor_id) {
    // Vendedor enviando a cliente - verificar que el destinatario es cliente válido
    $sql_cliente = "SELECT 1 FROM chat WHERE producto_id = ? AND (remitente_id = ? OR destinatario_id = ?) LIMIT 1";
    $stmt_cliente = $conn->prepare($sql_cliente);
    $stmt_cliente->bind_param("iii", $producto_id, $destinatario_id, $destinatario_id);
    $stmt_cliente->execute();
    
    if ($stmt_cliente->get_result()->num_rows === 0) {
        header('HTTP/1.1 400 Bad Request');
        die(json_encode(['error' => 'Cliente no válido para este chat.']));
    }
} else {
    // Cliente enviando a vendedor - verificar que el destinatario es el vendedor del producto
    if ($destinatario_id != $vendedor_id) {
        header('HTTP/1.1 400 Bad Request');
        die(json_encode(['error' => 'Destinatario no válido.']));
    }
}

// Insertar mensaje
$sql = "INSERT INTO chat (producto_id, remitente_id, destinatario_id, mensaje) VALUES (?, ?, ?, ?)";
$stmt = $conn->prepare($sql);
$stmt->bind_param("iiis", $producto_id, $remitente_id, $destinatario_id, $mensaje);

if ($stmt->execute()) {
    echo json_encode(['success' => true, 'id' => $stmt->insert_id]);
} else {
    header('HTTP/1.1 500 Internal Server Error');
    echo json_encode(['error' => 'Error al guardar el mensaje.']);
}
?>