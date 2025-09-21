<?php
include("../ConexionDB.php");
session_start();

if (!isset($_POST['id_cotizacion'])) {
    die("ID de cotización no proporcionado.");
}

$id_cotizacion = $_POST['id_cotizacion'];
$id_cliente = $_SESSION['id'];

// Obtener cotización
$sql = "SELECT * FROM cotizaciones WHERE id = ? AND id_cliente = ?";
$stmt = $conn->prepare($sql);
if (!$stmt) {
    die("Error al preparar la consulta: " . $conn->error);
}
$stmt->bind_param("ii", $id_cotizacion, $id_cliente);
$stmt->execute();
$result = $stmt->get_result();

if ($row = $result->fetch_assoc()) {
    // Insertar en carrito
    $insert = $conn->prepare("INSERT INTO carrito_compras (id_usuario, id_producto, cantidad, precio_acordado) VALUES (?, ?, ?, ?)");
    if (!$insert) {
        die("Error al preparar INSERT: " . $conn->error);
    }
    $insert->bind_param("iiid", $id_cliente, $row['id_producto'], $row['cantidad'], $row['precio_cotizado']);
    $insert->execute();

    // Marcar cotización como aceptada
    $update = $conn->prepare("UPDATE cotizaciones SET estado = 'aceptada' WHERE id = ?");
    $update->bind_param("i", $id_cotizacion);
    $update->execute();

    header("Location: ../Carrito/Carrito.php");
    exit();
} else {
    echo "Cotización no encontrada.";
}
?>