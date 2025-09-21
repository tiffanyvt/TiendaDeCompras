<?php
require '../ConexionDB.php';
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
    $sexo = ($_POST['gender'] === 'male') ? 1 : 2; 
    $perfil_publico = isset($_POST['public_profile']) ? 1 : 0;

    if (strlen($nuevo_nombre_usuario) < 3 || preg_match('/\s/', $nuevo_nombre_usuario)) {
        $_SESSION['error_message'] = "El nombre de usuario debe tener minimo 3 caracteres y no debe tener espacios en blanco.";
        header("Location: PerfilVendedor.php");
        exit;
    }

    $password_pattern = '/^(?=.*[A-ZÑ])(?=.*[a-zñ])(?=.*\d)(?=.*[@$!%*?&])[A-Za-zñÑ\d@$!%*?&]{8,}$/';
    if (!preg_match($password_pattern, $nueva_contraseña) || preg_match('/\s/', $nueva_contraseña)) {
        $_SESSION['error_message'] = "La contraseña debe tener al menos 8 caracteres, una mayúscula, una minúscula, un número y un símbolo (¡”#$%&amp;/=’?¡¿:;,.-_+*{][}).";
        header("Location: PerfilVendedor.php");
        exit;
    }

    if (strlen($nombre_completo) < 3) {
        $_SESSION['error_message'] = "El nombre completo debe tener al menos 3 caracteres y no contener espacios.";
        header("Location: PerfilVendedor.php");
        exit;
    }

    $imagen_perfil = null;
    if (isset($_FILES['nuevaImagenPerfil']) && $_FILES['nuevaImagenPerfil']['error'] === UPLOAD_ERR_OK) {
        $imagen_perfil = file_get_contents($_FILES['nuevaImagenPerfil']['tmp_name']);
    }

    // Actualizar en la tabla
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
            window.location.href = 'PerfilVendedor.php';
        </script>";
    } else {
        $_SESSION['error_message'] = "Hubo un error al actualizar el perfil: " . $stmt->error;
    }
}
?>