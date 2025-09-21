<?php
require '../ConexionDB.php';

header('Content-Type: application/json');

if (isset($_POST['id_carrito'], $_POST['cantidad'])) {
    $id_carrito = intval($_POST['id_carrito']);
    $cantidad = intval($_POST['cantidad']);

    // Verificar si el producto en el carrito es de tipo cotización
    $query_tipo = "SELECT p.tipo_venta FROM carrito_compras c
                   JOIN productos p ON c.id_producto = p.id_producto
                   WHERE c.id_carrito = ?";
    $stmt = $conn->prepare($query_tipo);
    $stmt->bind_param("i", $id_carrito);
    $stmt->execute();
    $stmt->bind_result($tipo_producto);
    $stmt->fetch();
    $stmt->close();

    if ($tipo_producto === 'cotizacion') {
        echo json_encode(['success' => false, 'message' => 'No se puede modificar la cantidad de un producto cotizado.']);
        exit;
    }

    // Actualizar la cantidad en la base de datos
    $query = "UPDATE carrito_compras SET cantidad = ? WHERE id_carrito = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("ii", $cantidad, $id_carrito);

    if ($stmt->execute()) {
        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['success' => false, 'message' => 'No se pudo actualizar la cantidad.']);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Datos inválidos.']);
}
?>
