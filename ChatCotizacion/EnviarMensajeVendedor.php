<?php
session_start();
require '../ConexionDB.php';

// Verificación robusta de sesión y rol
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
$producto_id = $_POST['producto_id'] ?? null;
$cliente_id = $_POST['destinatario_id'] ?? null;
$mensaje = trim($_POST['mensaje'] ?? '');

// Validar datos recibidos
if (!$producto_id || !$cliente_id || empty($mensaje)) {
    header('HTTP/1.1 400 Bad Request');
    die(json_encode(['error' => 'Datos incompletos.']));
}

// Verificar que el producto pertenece al vendedor
$sql_verificar = "SELECT 1 FROM productos WHERE id_producto = ? AND vendedor = ?";
$stmt_verificar = $conn->prepare($sql_verificar);
$stmt_verificar->bind_param("ii", $producto_id, $vendedor_id);
$stmt_verificar->execute();

if ($stmt_verificar->get_result()->num_rows === 0) {
    header('HTTP/1.1 403 Forbidden');
    die(json_encode(['error' => 'No tienes permiso para enviar mensajes en este chat.']));
}

// Insertar el mensaje en la base de datos
$sql = "INSERT INTO chat (producto_id, remitente_id, destinatario_id, mensaje) 
        VALUES (?, ?, ?, ?)";
$stmt = $conn->prepare($sql);
$stmt->bind_param("iiis", $producto_id, $vendedor_id, $cliente_id, $mensaje);

if ($stmt->execute()) {
    echo json_encode(['success' => true, 'id' => $stmt->insert_id]);
} else {
    header('HTTP/1.1 500 Internal Server Error');
    echo json_encode(['error' => 'Error al guardar el mensaje.']);
}
?>