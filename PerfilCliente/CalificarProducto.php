<?php
require '../ConexionDB.php';
session_start();

if (!isset($_SESSION['id'])) {
    echo json_encode(['success' => false, 'message' => 'Inicia sesión para calificar.']);
    exit;
}

$id_usuario = $_SESSION['id'];
$id_producto = $_POST['id_producto'];
$comentario = trim($_POST['comentario']);
$valoracion = floatval($_POST['valoracion']);

$query_verificar = "SELECT COUNT(*) AS total FROM comentarios_productos WHERE id_usuario = ? AND id_producto = ?";
$stmt_verificar = $conn->prepare($query_verificar);
$stmt_verificar->bind_param('ii', $id_usuario, $id_producto);
$stmt_verificar->execute();
$result_verificar = $stmt_verificar->get_result();
$row_verificar = $result_verificar->fetch_assoc();

if ($row_verificar['total'] > 0) {
    echo json_encode(['success' => false, 'message' => 'Ya has calificado este producto.']);
    exit;
}

$query_insertar = "INSERT INTO comentarios_productos (id_usuario, id_producto, comentario, valoracion) VALUES (?, ?, ?, ?)";
$stmt_insertar = $conn->prepare($query_insertar);
$stmt_insertar->bind_param('iisd', $id_usuario, $id_producto, $comentario, $valoracion);

if ($stmt_insertar->execute()) {
    
    $query_actualizar_valoracion = "
        UPDATE productos p
        SET p.valoracion = (
            SELECT AVG(cp.valoracion) 
            FROM comentarios_productos cp
            WHERE cp.id_producto = p.id_producto
        )
        WHERE p.id_producto = ?";
    $stmt_actualizar_valoracion = $conn->prepare($query_actualizar_valoracion);
    $stmt_actualizar_valoracion->bind_param('i', $id_producto);
    $stmt_actualizar_valoracion->execute();

    echo json_encode(['success' => true, 'message' => 'El comentario y la valoración fueron guardados con exito.']);
} else {
    echo json_encode(['success' => false, 'message' => 'Hubo un error al hacer el comentario y guardar la valoración.']);
}
