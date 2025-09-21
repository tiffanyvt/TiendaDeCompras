<?php
require '../ConexionDB.php';
session_start();

if (!isset($_SESSION['nombre_usuario'])) {
    header("Location: ../Login/Login.php");
    exit;
}

$id_usuario = $_SESSION['id'];

if (isset($_GET['id'])) {
    $id_producto = (int) $_GET['id'];

    $query_producto = "SELECT cantidad FROM productos WHERE id_producto = ? AND estado = 'autorizado'";
    $stmt_producto = $conn->prepare($query_producto);
    $stmt_producto->bind_param("i", $id_producto);
    $stmt_producto->execute();
    $result_producto = $stmt_producto->get_result();

    if ($result_producto->num_rows > 0) {
        $producto = $result_producto->fetch_assoc();

        // Verificar si hay suficiente cantidad disponible
        if ($producto['cantidad'] > 0) {

            // Comprobar si el producto ya está en el carrito
            $query_carrito = "SELECT cantidad FROM carrito_compras WHERE id_usuario = ? AND id_producto = ?";
            $stmt_carrito = $conn->prepare($query_carrito);
            $stmt_carrito->bind_param("ii", $id_usuario, $id_producto);
            $stmt_carrito->execute();
            $result_carrito = $stmt_carrito->get_result();

            if ($result_carrito->num_rows > 0) {
                // Actualizar la cantidad en el carrito
                $carrito = $result_carrito->fetch_assoc();
                $nueva_cantidad = $carrito['cantidad'] + 1;

                // Verificar si la nueva cantidad excede el stock disponible
                if ($nueva_cantidad <= $producto['cantidad']) {
                    $query_actualizar = "UPDATE carrito_compras SET cantidad = ? WHERE id_usuario = ? AND id_producto = ?";
                    $stmt_actualizar = $conn->prepare($query_actualizar);
                    $stmt_actualizar->bind_param("iii", $nueva_cantidad, $id_usuario, $id_producto);
                    $stmt_actualizar->execute();
                } else {
                    echo "<script>
                         alert('No hay stock disponible para seguir agregando al carrito.');
                         window.location.href = 'PaginaInicio.php';
                    </script>";
                    exit;
                }
            } else {
                // Insertar el producto en el carrito con cantidad 1
                $query_insertar = "INSERT INTO carrito_compras (id_usuario, id_producto, cantidad) VALUES (?, ?, 1)";
                $stmt_insertar = $conn->prepare($query_insertar);
                $stmt_insertar->bind_param("ii", $id_usuario, $id_producto);
                $stmt_insertar->execute();
            }

            // Redirigir con un mensaje de éxito
             echo "<script>
                         alert('El producto fue agregado al carrito.');
                         window.location.href = 'PaginaInicio.php';
                    </script>";
            exit;
        } else {
            echo "El producto ya no tiene stock disponible.";
            exit;
        }
    } else {
        echo "El producto no existe o no está autorizado.";
        exit;
    }
} else {
    echo "No se especificó un producto para agregar al carrito.";
    exit;
}
?>
