<?php
include '..//ConexionDB.php';

$id_lista = $_POST['id_lista'];

$query = "DELETE FROM listas_deseos WHERE id_lista = $id_lista";

if ($conn->query($query)) {
    header('Location: PerfilCliente.php?tab=lista-deseos');
} else {
    echo "Error: " . $conn->error;
}
?>