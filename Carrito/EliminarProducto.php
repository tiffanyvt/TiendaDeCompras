<?php
require '../ConexionDB.php';

if (isset($_POST['id_carrito'])) {
    $id_carrito = intval($_POST['id_carrito']);

    // Eliminar el producto del carrito
    $query = "DELETE FROM carrito_compras WHERE id_carrito = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $id_carrito);

    if ($stmt->execute()) {
        header("Location: Carrito.php");
    } else {
        echo "Error al eliminar el producto del carrito.";
    }
}
?>
