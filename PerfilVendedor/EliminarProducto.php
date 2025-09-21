<?php
require '../ConexionDB.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id_producto'])) {
    $id_producto = $_POST['id_producto'];

    $query = "UPDATE productos SET borrar = 1 WHERE id_producto = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $id_producto);
    
    if ($stmt->execute()) {
        header("Location: PerfilVendedor.php");
        exit;
    } else {
        echo "Hubo un error al intentar eliminar el producto.";
    }
} else {
    header("Location: PerfilVendedor.php");
    exit;
}
