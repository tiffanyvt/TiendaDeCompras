<?php
require '../ConexionDB.php';
session_start();

$usuario_id = $_SESSION['id'];

$query = "SELECT id_lista, nombre_lista FROM listas_deseos WHERE id_usuario = $usuario_id";
$result = $conn->query($query);

$lists = [];
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $lists[] = $row;
    }
}

echo json_encode(['lists' => $lists]);
?>