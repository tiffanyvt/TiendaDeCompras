<?php
require '../ConexionDB.php';
session_start();

if (!isset($_SESSION['nombre_usuario'])) {
    header("Location: ../Login/Login.php");
    exit;
}

$id_usuario = $_SESSION['id'];

if (isset($_POST['id_producto']) && isset($_POST['cantidad'])) {
    $id_producto = (int) $_POST['id_producto'];
    $cantidad = (int) $_POST['cantidad'];

    if ($cantidad <= 0) {
        echo "<script>
              alert('La cantidad debe ser mayor a cero.');
              window.location.href = 'DetallesProducto.php?id=$id_producto';
              </script>";
        exit;
    }

    $query_producto = "SELECT cantidad FROM productos WHERE id_producto = ? AND estado = 'autorizado'";
    $stmt_producto = $conn->prepare($query_producto);
    $stmt_producto->bind_param("i", $id_producto);
    $stmt_producto->execute();
    $result_producto = $stmt_producto->get_result();

    if ($result_producto->num_rows > 0) {
        $producto = $result_producto->fetch_assoc();

        // Verificar si hay suficiente stock disponible
        if ($cantidad <= $producto['cantidad']) {
            // Comprobar si el producto ya está en el carrito
            $query_carrito = "SELECT cantidad FROM carrito_compras WHERE id_usuario = ? AND id_producto = ?";
            $stmt_carrito = $conn->prepare($query_carrito);
            $stmt_carrito->bind_param("ii", $id_usuario, $id_producto);
            $stmt_carrito->execute();
            $result_carrito = $stmt_carrito->get_result();

            if ($result_carrito->num_rows > 0) {
                // Actualizar la cantidad en el carrito
                $carrito = $result_carrito->fetch_assoc();
                $nueva_cantidad = $carrito['cantidad'] + $cantidad;

                // Verificar si la nueva cantidad excede el stock disponible
                if ($nueva_cantidad <= $producto['cantidad']) {
                    $query_actualizar = "UPDATE carrito_compras SET cantidad = ? WHERE id_usuario = ? AND id_producto = ?";
                    $stmt_actualizar = $conn->prepare($query_actualizar);
                    $stmt_actualizar->bind_param("iii", $nueva_cantidad, $id_usuario, $id_producto);
                    $stmt_actualizar->execute();
                } else {
                    echo "<script>
                          alert('No hay stock disponible para agregar esa cantidad.');
                          window.location.href = 'DetallesProducto.php?id_producto=$id_producto';
                          </script>";
                    exit;
                }
            } else {
                // Insertar el producto en el carrito con la cantidad especificada
                $query_insertar = "INSERT INTO carrito_compras (id_usuario, id_producto, cantidad) VALUES (?, ?, ?)";
                $stmt_insertar = $conn->prepare($query_insertar);
                $stmt_insertar->bind_param("iii", $id_usuario, $id_producto, $cantidad);
                $stmt_insertar->execute();
            }

            // Redirigir con un mensaje de éxito
            echo "<script>
                  alert('El producto fue agregado al carrito.');
                  window.location.href = 'DetallesProducto.php?id=$id_producto';
                  </script>";
            exit;
        } else {
            echo "<script>
                  alert('No hay stock disponible para agregar esa cantidad.');
                  window.location.href = 'DetallesProducto.php?id=$id_producto';
                  </script>";
            exit;
        }
    } else {
        echo "<script>
              alert('El producto no existe o no está autorizado.');
              window.location.href = 'DetallesProducto.php?id=$id_producto';
              </script>";
        exit;
    }
} else {
    echo "<script>
          alert('No se especificaron los datos necesarios para agregar al carrito.');
          window.location.href = 'DetallesProducto.php?id=$id_producto';
          </script>";
    exit;
}
?>