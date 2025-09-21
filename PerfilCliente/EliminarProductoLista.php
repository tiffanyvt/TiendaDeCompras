<?php
require '../ConexionDB.php';
session_start();

if (!isset($_SESSION['id'])) {
    header("Location: ../Login/Login.php");
    exit;
}

// Verificar si los parámetros necesarios están presentes
if (!isset($_GET['id_lista']) || !isset($_GET['id_producto'])) {
    echo "Faltan parámetros.";
    exit;
}

$id_lista = $_GET['id_lista'];
$id_producto = $_GET['id_producto'];
$usuario_id = $_SESSION['id'];

// Verificar que el usuario sea el propietario de la lista
$query_lista = "SELECT id_lista 
                FROM listas_deseos 
                WHERE id_lista = ? AND id_usuario = ?";
$stmt = $conn->prepare($query_lista);
$stmt->bind_param("ii", $id_lista, $usuario_id);
$stmt->execute();
$result_lista = $stmt->get_result();

if ($result_lista->num_rows === 0) {
    echo "No tienes permiso para modificar esta lista.";
    exit;
}

// Eliminar el producto de la lista
$query_eliminar = "DELETE FROM listas_deseos_productos 
                   WHERE id_lista = ? AND id_producto = ?";
$stmt = $conn->prepare($query_eliminar);
$stmt->bind_param("ii", $id_lista, $id_producto);
if ($stmt->execute()) {
    header("Location: VerLista.php?id_lista=$id_lista");
} else {
    echo "Error al eliminar el producto.";
}
?>
