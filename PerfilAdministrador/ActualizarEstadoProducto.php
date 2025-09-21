<?php
require '../ConexionDB.php';

session_start();  // Asegúrate de iniciar la sesión si no lo has hecho

if (!isset($_SESSION['nombre_usuario'])) {
    header("Location: ../Login/Login.php");
    exit;
}

$id_admin = $_SESSION['id'];

// Comprobar si se ha enviado la solicitud
if (isset($_POST['id_producto']) && isset($_POST['accion'])) {
    $id_producto = $_POST['id_producto'];
    $accion = $_POST['accion']; // "autorizar" o "rechazar"

    // Determinar el nuevo estado basado en la acción
    $nuevo_estado = ($accion == 'autorizar') ? 'autorizado' : 'rechazado';

    // Actualizar el estado del producto y registrar al administrador
    $query = "UPDATE productos SET estado = ?, id_adminautorizado = ? WHERE id_producto = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("sii", $nuevo_estado, $id_admin, $id_producto);

    if ($stmt->execute()) {
        // Redirigir con mensaje de éxito usando una variable de sesión
        $_SESSION['mensaje'] = "Estado del producto actualizado con éxito.";
        header("Location: PerfilAdministrador.php");
        exit;
    } else {
        // Si hay un error, mostrar un mensaje de error
        echo "Error al actualizar el estado del producto: " . $stmt->error;
    }
} else {
    // Si no se recibe la solicitud esperada, redirigir al perfil
    header("Location: PerfilAdministrador.php");
    exit;
}
?>
