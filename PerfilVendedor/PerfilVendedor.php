<?php
require '../ConexionDB.php';
session_start();

if (isset($_GET['logout'])) {
    session_unset();
    session_destroy();
    header("Location: ../Login/Login.php");
    exit;
}

if (!isset($_SESSION['nombre_usuario'])) {
    header("Location: ../Login/Login.php");
    exit;
}

$nombre_usuario = $_SESSION['nombre_usuario'];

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


$imagen_usuario = null;
$query = "SELECT avatar FROM usuarios WHERE nombre_usuario = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("s", $nombre_usuario);
$stmt->execute();
$stmt->bind_result($imagen_usuario);
$stmt->fetch();
$stmt->close();

$imagen_base64 = $imagen_usuario ? "data:image/png;base64," . base64_encode($imagen_usuario) : "default_profile.png";
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Perfil de vendedor</title>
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
        
    <h1 class="text-center">Perfil de Vendedor</h1>

    <!-- PERFIL Y CERRAR SESION A LA DERECHA -->
        <ul class="navbar-nav">
            <a class="nav-link" href="../ChatCotizacion/ListaDeClientes.php" title="Ver chats">
                    <i class="bi bi-chat-dots" style="font-size: 24px; color: white;"></i>
            </a>
            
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

        <ul class="nav nav-tabs mt-4" id="vendedorTabs" role="tablist">
            <li class="nav-item">
                <a class="nav-link " id="perfil-tab" data-toggle="tab" href="#perfil" role="tab" aria-controls="perfil" aria-selected="false">Ver perfil</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" id="editar-perfil-tab" data-toggle="tab" href="#editar-perfil" role="tab" aria-controls="editar-perfil" aria-selected="false">Editar perfil</a>
            </li>
            <li class="nav-item">
                <a class="nav-link " id="crear-producto-tab" data-toggle="tab" href="#crear-producto" role="tab" aria-controls="crear-producto" aria-selected="false">Publicar un producto</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" id="productos-publicados-tab" data-toggle="tab" href="#productos-publicados" role="tab" aria-controls="productos-publicados" aria-selected="false">Productos publicados</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" id="ventas-tab" data-toggle="tab" href="#ventas" role="tab" aria-controls="ventas" aria-selected="false">Consulta de ventas</a>
            </li>
        </ul>

        <div class="tab-content" id="vendedorTabsContent">
             <div class="tab-pane fade" id="perfil" role="tabpanel" aria-labelledby="perfil-tab">
                <h3 style="margin-top: 5px; text-align:center;">Perfil</h3>
                <hr>
                <?php include 'VerPerfilVendedorForm.php'; ?>
            </div>
          
            <div class="tab-pane fade" id="editar-perfil" role="tabpanel" aria-labelledby="editar-perfil-tab">
                <h3 style="margin-top: 5px; text-align:center;">Editar perfil</h3>
                <hr>
                <?php include 'EditarPerfilForm.php'; ?>
            </div>
            
            <div class="tab-pane fade show active" id="crear-producto" role="tabpanel" aria-labelledby="crear-producto-tab">
                 <h3 style="margin-top: 5px; text-align:center;">Publicar producto</h3>
                   <hr>
                <?php include 'CrearProductoForm.php'; ?>
            </div>
           
            <div class="tab-pane fade" id="productos-publicados" role="tabpanel" aria-labelledby="productos-publicados-tab">
                 <h3 style="margin-top: 5px; text-align:center;">Productos publicados</h3>
                   <hr>
                <?php include 'ProductosPublicados.php'; ?>
            </div>
            
            <div class="tab-pane fade" id="ventas" role="tabpanel" aria-labelledby="ventas-tab">
                 <h3 style="margin-top: 5px; text-align:center;">Consultar ventas</h3>
                   <hr>
                <?php include 'ConsultasVentas.php'; ?>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener("DOMContentLoaded", function () {
            const tabs = document.querySelectorAll('#vendedorTabs .nav-link');
            const tabContent = document.querySelectorAll('#vendedorTabsContent .tab-pane');
            const activeTab = localStorage.getItem('activeTab'); // Obtener pestaña almacenada
            
            if (activeTab) {

                tabs.forEach(tab => tab.classList.remove('active'));
                tabContent.forEach(content => content.classList.remove('show', 'active'));
                
                const activeTabElement = document.querySelector(`#vendedorTabs .nav-link[href="${activeTab}"]`);
                const activeContentElement = document.querySelector(`${activeTab}`);
                
                if (activeTabElement && activeContentElement) {
                    activeTabElement.classList.add('active');
                    activeContentElement.classList.add('show', 'active');
                }
            }

            tabs.forEach(tab => {
                tab.addEventListener('click', function () {
                    localStorage.setItem('activeTab', this.getAttribute('href'));
                });
            });
        });
    </script>
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
    <script src="script_validacion.js"></script>
</body>
</html>