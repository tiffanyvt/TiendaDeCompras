<?php
require '../ConexionDB.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Obtener los datos del formulario
    $id_producto = $_POST['id_producto'];
    $nombre = $_POST['nombreProducto'];
    $descripcion = $_POST['descripcionProducto'];
    $tipo_venta = isset($_POST['tipoVenta']) ? 'venta' : 'cotizacion';
    $categoria = $_POST['categoriaProducto'];
    $precio = $tipo_venta === 'venta' ? floatval($_POST['precioProducto']) : null;
    $cantidad = $tipo_venta === 'venta' ? intval($_POST['cantidadProducto']) : 1;
    
    
    // Verificar si se ha creado una nueva categoría
    if ($categoria == 'nueva') {

        $nombre_categoria_nueva = $_POST['nombreNuevaCategoria'];
        $descripcion_categoria_nueva = $_POST['descripcionNuevaCategoria'];

        if (!empty($nombre_categoria_nueva) && !empty($descripcion_categoria_nueva)) {
            
            $query_categoria = "INSERT INTO categorias (nombre, descripcion) VALUES (?, ?)";
            $stmt_categoria = $conn->prepare($query_categoria);
            $stmt_categoria->bind_param("ss", $nombre_categoria_nueva, $descripcion_categoria_nueva);
            $stmt_categoria->execute();
            
            $categoria = $nombre_categoria_nueva;
        }
    }

    $query = "UPDATE productos SET nombre = ?, descripcion = ?, categoria = ?, tipo_venta = ?, precio = ?, cantidad = ? WHERE id_producto = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("ssssdis", $nombre, $descripcion, $categoria, $tipo_venta, $precio, $cantidad, $id_producto);

    if ($stmt->execute()) {
        header("Location: PerfilVendedor.php?mensaje=El producto fue actualizado correctamente.");
    } else {

        echo "Error al actualizar el producto: " . $stmt->error;
    }
} else {
    
    header("Location: PerfilVendedor.php");
    exit;
}
?>
