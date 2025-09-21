<?php
session_start();
require '../ConexionDB.php'; 

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $usuario = trim($_POST['adminUsername'] ?? '');
    $password = trim($_POST['adminPassword'] ?? '');
    $remember = isset($_POST['adminRememberMe']);

    if (empty($usuario) || empty($password)) {
        $_SESSION['error_message'] = "Por favor complete todos los campos.";
        header("Location: LoginSuperadmin.php");
        exit;
    }

    // ROL = 1 ES SUPERADMIN
    $stmt = $conn->prepare("SELECT * FROM usuarios WHERE (correo = ? OR nombre_usuario = ?) AND rol_id = 1 LIMIT 1");
    $stmt->bind_param("ss", $usuario, $usuario);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result && $result->num_rows === 1) {
        $user = $result->fetch_assoc();

        if ($password == $user['contraseña']) {
            
            session_regenerate_id(true);
            $_SESSION['usuario_id'] = $user['id'];
            $_SESSION['nombre_usuario'] = $user['nombre_usuario'];
            $_SESSION['rol_id'] = $user['rol_id'];

            if (isset($_POST['adminRememberMe'])) {
                setcookie("adminUsername", $usuario, time() + (86400 * 30), "/"); 
                setcookie("adminPassword", $password, time() + (86400 * 30), "/");
            }
            else {
                setcookie("adminUsername", "", time() - 3600, "/"); 
                setcookie("adminPassword", "", time() - 3600, "/"); 
            }

            header("Location: DashboardSuperadmin.php");
            exit;
        } else {
            $_SESSION['error_message'] = "Contraseña incorrecta.";
        }
    } else {
        $_SESSION['error_message'] = "Acceso denegado. No eres Super Administrador.";
    }

    header("Location: LoginSuperadmin.php");
    exit;
}
?>