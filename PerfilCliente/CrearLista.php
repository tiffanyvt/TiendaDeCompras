<?php
include '..//ConexionDB.php';
session_start();

$nombre_lista = $_POST['nombre_lista'];
$descripcion_lista = $_POST['descripcion_lista'];
$estadolista = $_POST['estadolista'];
$id_usuario = $_SESSION['id'];

$query = "INSERT INTO listas_deseos (nombre_lista, descripcion, estadolista, id_usuario)
          VALUES ('$nombre_lista', '$descripcion_lista', $estadolista, $id_usuario)";

if ($conn->query($query)) {
    header('Location: PerfilCliente.php?tab=lista-deseos');
} else {
    echo "Error: " . $conn->error;
}
?>