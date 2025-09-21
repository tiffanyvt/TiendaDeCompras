<?php
session_start();
require '../ConexionDB.php';

if (!isset($_SESSION['id'])) {
    die(json_encode(['success' => false, 'error' => 'Debe iniciar sesión']));
}

$producto_id = $_POST['producto_id'] ?? null;
$precio = $_POST['precio'] ?? null;
$usuario_id = $_SESSION['id'];

// Validaciones
if (!$producto_id || !$precio) {
    die(json_encode(['success' => false, 'error' => 'Datos incompletos']));
}

// Insertar en carrito_compras
$sql = "INSERT INTO carrito_compras (usuario_id, producto_id, cantidad, es_cotizacion, precio_acordado, fecha_agregado)
        VALUES (?, ?, 1, 1, ?, NOW())
        ON DUPLICATE KEY UPDATE 
        cantidad = cantidad + 1, 
        precio_acordado = VALUES(precio_acordado)";

$stmt = $conn->prepare($sql);
$stmt->bind_param("iid", $usuario_id, $producto_id, $precio);

if ($stmt->execute()) {
    // Actualizar sesión
    if (!isset($_SESSION['carrito'])) {
        $_SESSION['carrito'] = [];
    }
    
    $_SESSION['carrito'][] = [
        'producto_id' => $producto_id,
        'precio' => $precio,
        'es_cotizacion' => 1,
        'cantidad' => 1
    ];
    
    echo json_encode(['success' => true]);
} else {
    echo json_encode(['success' => false, 'error' => 'Error al guardar en carrito']);
}
?>