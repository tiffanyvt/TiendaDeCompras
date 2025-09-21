<?php
require '../ConexionDB.php';
session_start();

$usuario_id = $_SESSION['id'];
$nombre_lista = $_POST['newListName'];
$descripcion = $_POST['newListDescription'];
$estadolista = $_POST['newestadolista'];
$product_id = $_POST['product_id'];

$query = "INSERT INTO listas_deseos (nombre_lista, descripcion, estadolista, id_usuario) 
          VALUES ('$nombre_lista', '$descripcion', $estadolista, $usuario_id)";
if ($conn->query($query)) {
    $new_list_id = $conn->insert_id;

    $query_add_product = "INSERT INTO listas_deseos_productos (id_lista, id_producto) 
                          VALUES ($new_list_id, $product_id)";
    if ($conn->query($query_add_product)) {
        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['success' => false, 'error' => $conn->error]);
    }
} else {
    echo json_encode(['success' => false, 'error' => $conn->error]);
}
?>