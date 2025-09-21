<?php
require '../ConexionDB.php';
session_start();

// Verificar si el usuario ha solicitado cerrar sesión
if (isset($_GET['logout'])) {
    session_unset();
    session_destroy();
    header("Location: ../Login/Login.php");
    exit;
}

// Verificar si el usuario inició sesión y si es admin
if (!isset($_SESSION['nombre_usuario']) ) {
    header("Location: ../Login/Login.php");
    exit;
}

$nombre_usuario = $_SESSION['nombre_usuario'];
// Consultar la información del administrador desde la base de datos
$query = "SELECT * FROM usuarios WHERE nombre_usuario = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("s", $nombre_usuario);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 1) {
    $usuario = $result->fetch_assoc();
    if (!empty($usuario['fecha_nacimiento'])) {
        $fecha_nacimiento = new DateTime($usuario['fecha_nacimiento']);
        $hoy = new DateTime();
        $usuario['edad'] = $hoy->diff($fecha_nacimiento)->y;
    } else {
        $usuario['edad'] = '';
    }
} else {
    echo "Hubo un error: El usuario no fue encontrado.";
    exit;
}

// Recuperar la imagen del usuario desde la base de datos
$imagen_usuario = null;
$query = "SELECT avatar FROM usuarios WHERE nombre_usuario = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("s", $nombre_usuario);
$stmt->execute();
$stmt->bind_result($imagen_usuario);
$stmt->fetch();
$stmt->close();

// Convertir la imagen binaria a formato base64 para mostrarla
$imagen_base64 = $imagen_usuario ? "data:image/png;base64," . base64_encode($imagen_usuario) : "default_profile.png";
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Perfil de Administrador</title>
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="styles.css">
</head>
<body>

<!--..............NAVBAR............-->
<nav class="navbar navbar-expand-lg">
    <a class="navbar-brand" href="../PaginaInicio/PaginaInicio.php">
        <img src="../link2shop.png" alt="Logo">
    </a>

    <div class="collapse navbar-collapse" id="navbarNav">
        
    <h1 class="text-center">Perfil de Administrador</h1>

    <!-- PERFIL Y CERRAR SESION A LA DERECHA -->
        <ul class="navbar-nav">
            <li class="nav-item">
                <a class="nav-link" href="<?php echo $perfil_url; ?>">
                    <img src="<?php echo $imagen_base64; ?>" alt="Imagen de perfil" class="rounded-circle" style="width: 40px; height: 40px; object-fit: cover;">
                </a>
            </li>
            
            <li class="nav-item">
                <a class="nav-link" href="?logout=true">
                   <i class="bi bi-box-arrow-right" title="Cerrar sesión" style="font-size: 24px;"></i>
                </a>
            </li>
        </ul>
    </div>
</nav>
<!--..............NAVBAR............-->

    <div class="container mt-5">

        <!-- Opciones del perfil -->
        <ul class="nav nav-tabs mt-4" id="adminTabs" role="tablist">
            <li class="nav-item">
                <a class="nav-link " id="perfil-tab" data-toggle="tab" href="#perfil" role="tab" aria-controls="perfil" aria-selected="false">Ver perfil</a>
            </li>
            <li class="nav-item">
                <a class="nav-link show active" id="editar-perfil-tab" data-toggle="tab" href="#editar-perfil" role="tab" aria-controls="editar-perfil" aria-selected="false">Editar perfil</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" id="autorizar-productos-tab" data-toggle="tab" href="#autorizar-productos" role="tab" aria-controls="autorizar-productos" aria-selected="false">Autorizar productos</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" id="historial-productos-tab" data-toggle="tab" href="#historial-productos" role="tab" aria-controls="historial-productos" aria-selected="false">Historial de productos autorizados</a>
            </li>
        </ul>

        <div class="tab-content mt-4" id="adminTabsContent">
            <div class="tab-pane fade" id="perfil" role="tabpanel" aria-labelledby="perfil-tab">
                <h3 style="margin-top: 5px; text-align:center;">Perfil</h3>
                <hr>
                <?php include 'VerPerfilAdministradorForm.php'; ?>
            </div>
           
            <div class="tab-pane fade" id="editar-perfil" role="tabpanel" aria-labelledby="editar-perfil-tab">
                <h3 style="margin-top: 5px; text-align:center;">Editar perfil</h3>
                <hr>
                <?php include 'EditarPerfilForm.php'; ?>
            </div>

            <div class="tab-pane fade" id="autorizar-productos" role="tabpanel" aria-labelledby="autorizar-productos-tab">
                <h3 style="margin-top: 5px; text-align:center;">Autorizar productos</h3>
                <hr>
                <?php include 'AutorizarProductos.php'; ?>
            </div>

            <div class="tab-pane fade" id="historial-productos" role="tabpanel" aria-labelledby="historial-productos-tab">
                <h3 style="margin-top: 5px; text-align:center;">Historial de productos autorizados</h3>
                <hr>
                <?php include 'HistorialProductosAutorizados.php'; ?>
            </div>
        </div>
    </div>

    <!-- Scripts -->
    <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>

    <script src="script_validacion.js"></script>
</body>
</html>
