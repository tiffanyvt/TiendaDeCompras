<?php
include("../ConexionDB.php");
session_start();

$id_vendedor = $_SESSION['id']; // Asegúrate de que el vendedor esté autenticado
$id_producto = $_POST['id_producto'];
$id_cliente = $_POST['id_cliente'];
$precio = $_POST['precio'];
$cantidad = $_POST['cantidad'];

$sql = "INSERT INTO cotizaciones (id_producto, id_vendedor, id_cliente, precio_cotizado, cantidad)
        VALUES (?, ?, ?, ?, ?)";
$stmt = $conn->prepare($sql);
$stmt->bind_param("iiidi", $id_producto, $id_vendedor, $id_cliente, $precio, $cantidad);
$stmt->execute();

if ($stmt->affected_rows > 0) {
    echo "Cotización enviada.";
} else {
    echo "Error al enviar cotización.";
}
?>