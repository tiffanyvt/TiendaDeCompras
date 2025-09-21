<?php
require '../ConexionDB.php';

if (!isset($_SESSION['nombre_usuario'])) {
    header("Location: ../Login/Login.php");
    exit;
}

// Consultar los productos con estado 'pendiente'
$query = "SELECT p.id_producto, p.nombre, p.descripcion, p.tipo_venta, p.cantidad, p.precio
          FROM productos p
          WHERE p.estado = 'pendiente'";
$result = $conn->query($query);

// Si hay productos pendientes, mostrarlos en una lista
if ($result->num_rows > 0) {
    echo '<div class="list-group">';
    while ($producto = $result->fetch_assoc()) {
        $id_producto = $producto['id_producto'];
        $nombre = $producto['nombre'];
        $descripcion = $producto['descripcion'];
        $tipo_venta = $producto['tipo_venta'] == 'venta' ? 'Venta' : 'Cotización';
        $cantidad = $producto['cantidad'];
        $precio = $producto['precio'];

        // Consultar las imágenes del producto
        $query_imagenes = "SELECT contenido, tipo_imagen FROM imagenes WHERE id_producto = ?";
        $stmt_imagenes = $conn->prepare($query_imagenes);
        $stmt_imagenes->bind_param("i", $id_producto);
        $stmt_imagenes->execute();
        $imagenes_result = $stmt_imagenes->get_result();

        echo '<div class="list-group-item">';
        echo '<h5 class="mb-1">' . htmlspecialchars($nombre) . '</h5>';
        echo '<p><strong>Descripción:</strong> ' . htmlspecialchars($descripcion) . '</p>';
        echo '<p><strong>Tipo de venta:</strong> ' . $tipo_venta . '</p>';
        echo '<p><strong>Cantidad:</strong> ' . $cantidad . '</p>';
        if ($producto['tipo_venta'] === 'venta') {
            echo '<p><strong>Precio:</strong> $' . number_format($precio, 2) . '</p>';
        }

        // Mostrar imágenes (si existen)
        if ($imagenes_result->num_rows > 0) {
            echo '<div class="mb-3">';
            echo '<strong>Imágenes:</strong><br>';
            while ($imagen = $imagenes_result->fetch_assoc()) {
                $tipo_imagen = $imagen['tipo_imagen'];
                $contenido = base64_encode($imagen['contenido']);
                echo '<img src="data:' . $tipo_imagen . ';base64,' . $contenido . '" class="img-thumbnail" style="max-width: 200px; max-height: 200px; margin-right: 10px;">';
            }
            echo '</div>';
        } else {
            echo '<p><em>No hay imágenes disponibles para este producto.</em></p>';
        }

        // Botones para autorizar o rechazar
        echo '<form action="ActualizarEstadoProducto.php" method="POST" style="display:inline;">
                <input type="hidden" name="id_producto" value="' . $id_producto . '">
                <button type="submit" name="accion" value="autorizar" class="btn btn-success btn-sm">Autorizar</button>
              </form>';
        echo ' <form action="ActualizarEstadoProducto.php" method="POST" style="display:inline;">
                <input type="hidden" name="id_producto" value="' . $id_producto . '">
                <button type="submit" name="accion" value="rechazar" class="btn btn-danger btn-sm">Rechazar</button>
              </form>';
        echo '</div>';

        $stmt_imagenes->close();
    }
    echo '</div>';
} else {
    echo '<p>No hay productos pendientes de autorización.</p>';
}
?>
