<?php
require '../ConexionDB.php';
session_start();

// Verificar si el usuario está logueado y es un administrador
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
    $sexo = ($_POST['gender'] === 'male') ? 'Masculino' : 'Femenino';
    $perfil_publico = isset($_POST['public_profile']) ? 1 : 0;

    // Manejar imagen de perfil
    $imagen_perfil = null;
    if (isset($_FILES['nuevaImagenPerfil']) && $_FILES['nuevaImagenPerfil']['error'] === UPLOAD_ERR_OK) {
        $imagen_perfil = file_get_contents($_FILES['nuevaImagenPerfil']['tmp_name']);
    }

    // Verificar si el nuevo nombre de usuario ya existe en la base de datos
    $query_check = "SELECT COUNT(*) FROM usuarios WHERE nombre_usuario = ? AND nombre_usuario != ?";
    $stmt_check = $conn->prepare($query_check);
    $stmt_check->bind_param("ss", $nuevo_nombre_usuario, $nombre_usuario);
    $stmt_check->execute();
    $stmt_check->bind_result($count);
    $stmt_check->fetch();
    $stmt_check->close();

    if ($count > 0) {
        // Si el nombre de usuario ya existe, redirigir con un mensaje de error
        $_SESSION['error_message'] = "El nombre de usuario ya está en uso. Por favor, elige otro.";
        header("Location: PerfilAdministrador.php");
        exit;
    }

    // Preparar la consulta SQL de actualización
    if ($imagen_perfil) {
        $query = "UPDATE usuarios SET nombre_usuario = ?, nombre_completo = ?, avatar = ?, contraseña = ?, fecha_nacimiento = ?, sexo = ?, estadoperfil = ? WHERE nombre_usuario = ?";
        $stmt = $conn->prepare($query);
        $stmt->bind_param("ssssssis", $nuevo_nombre_usuario, $nombre_completo, $imagen_perfil, $nueva_contraseña, $fecha_nacimiento, $sexo, $perfil_publico, $nombre_usuario);
    } else {
        $query = "UPDATE usuarios SET nombre_usuario = ?, nombre_completo = ?, contraseña = ?, fecha_nacimiento = ?, sexo = ?, estadoperfil = ? WHERE nombre_usuario = ?";
        $stmt = $conn->prepare($query);
        $stmt->bind_param("sssssis", $nuevo_nombre_usuario, $nombre_completo, $nueva_contraseña, $fecha_nacimiento, $sexo, $perfil_publico, $nombre_usuario);
    }

    // Ejecutar la consulta
    if ($stmt->execute()) {
        $_SESSION['success_message'] = "Perfil actualizado correctamente.";
        $_SESSION['nombre_usuario'] = $nuevo_nombre_usuario; 
        echo "<script>
            alert('Los cambios fueron guardados con éxito.');
            window.location.href = 'PerfilAdministrador.php';
        </script>";
    } else {
        $_SESSION['error_message'] = "Hubo un error al actualizar el perfil: " . $stmt->error;
    }

}
?>
