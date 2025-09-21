<?php
include '..//ConexionDB.php'; 

$data = json_decode(file_get_contents('php://input'), true);
$id_lista = $data['id_lista'];
$estadolista = $data['estadolista'];

$query = "UPDATE listas_deseos SET estadolista = $estadolista WHERE id_lista = $id_lista";

if ($conn->query($query)) {
    echo json_encode(['success' => true]);
} else {
    echo json_encode(['success' => false, 'error' => $conn->error]);
}
?>