<?php
include '..//ConexionDB.php'; 
session_start();

if (!isset($_SESSION['nombre_usuario'])) {
    header("Location: ../Login/Login.php");
    exit;
}

$nombre_usuario = $_SESSION['nombre_usuario'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nuevo_nombre_usuario = trim($_POST['username']);
    $nueva_contraseña = trim($_POST['password']);
    $nombre_completo = trim($_POST['fullName']);
    $fecha_nacimiento = trim($_POST['dob']);
    $sexo = ($_POST['gender'] === 'male') ? 1 : 2; // Asignar valor para masculino o femenino
    $perfil_publico = isset($_POST['public_profile']) ? 1 : 0;

    // Manejar imagen de perfil
    $imagen_perfil = null;
    if (isset($_FILES['nuevaImagenPerfil']) && $_FILES['nuevaImagenPerfil']['error'] === UPLOAD_ERR_OK) {
        $imagen_perfil = file_get_contents($_FILES['nuevaImagenPerfil']['tmp_name']);
    }

    // Actualizar la información en la base de datos
    if ($imagen_perfil) {
        $update_query = "UPDATE usuarios SET 
                         nombre_usuario = ?, 
                         contraseña = ?, 
                         avatar = ?, 
                         nombre_completo = ?, 
                         fecha_nacimiento = ?, 
                         sexo = ?, 
                         estadoperfil = ? 
                         WHERE nombre_usuario = ?";
        $stmt = $conn->prepare($update_query);
        $stmt->bind_param("ssssssis", $nuevo_nombre_usuario, $nueva_contraseña, $imagen_perfil, $nombre_completo, $fecha_nacimiento, $sexo, $perfil_publico, $nombre_usuario);
    } else {
        $update_query = "UPDATE usuarios SET 
                         nombre_usuario = ?, 
                         contraseña = ?, 
                         nombre_completo = ?, 
                         fecha_nacimiento = ?, 
                         sexo = ?, 
                         estadoperfil = ? 
                         WHERE nombre_usuario = ?";
        $stmt = $conn->prepare($update_query);
        $stmt->bind_param("sssssis", $nuevo_nombre_usuario, $nueva_contraseña, $nombre_completo, $fecha_nacimiento, $sexo, $perfil_publico, $nombre_usuario);
    }

    if ($stmt->execute()) {
        $_SESSION['nombre_usuario'] = $nuevo_nombre_usuario; // Actualizar la variable de sesión
        echo "<script>
            alert('Los cambios fueron guardados con éxito');
            window.location.href = 'PerfilCliente.php';
        </script>";
    } else {
        echo "Error al actualizar la información: " . $conn->error;
    }
}
?>