<?php
require '../ConexionDB.php';

$data = json_decode(file_get_contents('php://input'), true);
$list_id = $data['list_id'];
$product_id = $data['product_id'];

$query = "INSERT INTO listas_deseos_productos (id_lista, id_producto) 
          VALUES ($list_id, $product_id)";

if ($conn->query($query)) {
    echo json_encode(['success' => true]);
} else {
    echo json_encode(['success' => false, 'error' => $conn->error]);
}
?>
