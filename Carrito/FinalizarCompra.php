<?php
require '../ConexionDB.php';
session_start();

if (!isset($_SESSION['nombre_usuario'])) {
    header("Content-Type: application/json");
    echo json_encode(['success' => false, 'message' => 'Usuario no autenticado.']);
    exit;
}

$id_usuario = $_SESSION['id'];
$input = file_get_contents("php://input");
$data = json_decode($input, true);

$orderID = $data['orderID'];
$total_compra = $data['total_compra'];

if (!isset($orderID) || !isset($total_compra)) {
    echo json_encode(['success' => false, 'message' => 'Datos incompletos enviados.']);
    exit;
}

$conn->begin_transaction();

try {
    // Obtener productos del carrito
    $queryCarrito = "SELECT cc.id_carrito, cc.id_producto, cc.cantidad, cc.precio_acordado,
                     p.precio, p.tipo_venta, p.vendedor, p.cantidad AS stock_actual
                     FROM carrito_compras cc
                     INNER JOIN productos p ON cc.id_producto = p.id_producto
                     WHERE cc.id_usuario = ?";
    $stmt = $conn->prepare($queryCarrito);
    $stmt->bind_param("i", $id_usuario);
    $stmt->execute();
    $result = $stmt->get_result();

    while ($row = $result->fetch_assoc()) {
        $idProducto = $row['id_producto'];
        $cantidad = $row['cantidad'];
        $precio = $row['precio'];
        $precio_acordado = $row['precio_acordado'];
        $tipo_venta = $row['tipo_venta'];
        $idVendedor = $row['vendedor'];
        $stockActual = $row['stock_actual'];

        if ($cantidad > $stockActual) {
            throw new Exception("La cantidad del producto {$idProducto} excede el stock disponible.");
        }

        // Determinar precio según tipo de venta
        $precioUnitario = ($tipo_venta === 'cotizacion') ? $precio_acordado : $precio;

        // Registrar transacción en compras_ventas
        $queryInsertVenta = "INSERT INTO compras_ventas (id_producto, id_cliente, id_vendedor, cantidad, precio_unitario)
                             VALUES (?, ?, ?, ?, ?)";
        $stmtInsert = $conn->prepare($queryInsertVenta);
        $stmtInsert->bind_param("iiiid", $idProducto, $id_usuario, $idVendedor, $cantidad, $precioUnitario);
        $stmtInsert->execute();

        // Actualizar stock del producto
        $nuevoStock = $stockActual - $cantidad;
        $queryUpdateStock = "UPDATE productos SET cantidad = ? WHERE id_producto = ?";
        $stmtUpdate = $conn->prepare($queryUpdateStock);
        $stmtUpdate->bind_param("ii", $nuevoStock, $idProducto);
        $stmtUpdate->execute();
    }

    // Vaciar carrito
    $queryDeleteCarrito = "DELETE FROM carrito_compras WHERE id_usuario = ?";
    $stmtDelete = $conn->prepare($queryDeleteCarrito);
    $stmtDelete->bind_param("i", $id_usuario);
    $stmtDelete->execute();

    $conn->commit();
    echo json_encode(['success' => true, 'message' => 'Compra finalizada con éxito.']);
} catch (Exception $e) {
    $conn->rollback();
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}

$stmt->close();
$conn->close();
?>
