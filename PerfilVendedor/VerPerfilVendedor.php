<?php
require '../ConexionDB.php';
session_start();

if (!isset($_SESSION['nombre_usuario'])) {
    header("Location: ../Login/Login.php");
    exit;
}

$nombre_usuario = $_SESSION['nombre_usuario'];

$query = "SELECT nombre_usuario, nombre_completo, fecha_nacimiento, sexo, avatar FROM usuarios WHERE nombre_usuario = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("s", $nombre_usuario);
$stmt->execute();
$result = $stmt->get_result();
$usuario = $result->fetch_assoc();

if ($usuario) {
    // Calcular edad
    $fecha_nacimiento = new DateTime($usuario['fecha_nacimiento']);
    $hoy = new DateTime();
    $usuario['edad'] = $hoy->diff($fecha_nacimiento)->y;

    // Codificar imagen solo si existe
    if (!empty($usuario['avatar'])) {
        $usuario['avatar_base64'] = base64_encode($usuario['avatar']);
    } else {
        $usuario['avatar_base64'] = '';
    }
} else {
    // Si no se encontró el usuario
    $usuario = [
        'nombre_usuario' => '',
        'nombre_completo' => '',
        'fecha_nacimiento' => '',
        'sexo' => '',
        'edad' => '',
        'avatar_base64' => ''
    ];
}
?>
