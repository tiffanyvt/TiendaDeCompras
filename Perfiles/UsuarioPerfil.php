<?php
require '../ConexionDB.php';
session_start();

if (isset($_GET['logout'])) {
    session_destroy();
    header("Location: ../Login/Login.php");
    exit;
}

if (!isset($_SESSION['id'])) {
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
} else {
    echo "Hubo un error, usuario no encontrado.";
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

$imagen_base64 = $imagen_usuario ? "data:image/png;base64," . base64_encode($imagen_usuario) : "default_profile.png"; // Usar una imagen predeterminada si no hay imagen en la BD

$id_usuario = isset($_GET['id']) ? intval($_GET['id']) : $_SESSION['id'];

// Obtener los datos del usuario
$query_usuario = "SELECT usuarios.*, roles.tipo_rol 
                  FROM usuarios 
                  INNER JOIN roles ON usuarios.rol_id = roles.id 
                  WHERE usuarios.id = ?";
$stmt = $conn->prepare($query_usuario);
$stmt->bind_param("i", $id_usuario);
$stmt->execute();
$result_usuario = $stmt->get_result();

if ($result_usuario->num_rows === 0) {
    echo "El usuario no fue encontrado.";
    exit;
}

$usuario = $result_usuario->fetch_assoc();
$estadoperfil = $usuario['estadoperfil'];
$rol = $usuario['tipo_rol'];

$query_rol_actual = "SELECT rol_id FROM usuarios WHERE id = ?";
$stmt_rol = $conn->prepare($query_rol_actual);
$stmt_rol->bind_param("i", $_SESSION['id']);
$stmt_rol->execute();
$stmt_rol->bind_result($rol_usuario);
$stmt_rol->fetch();
$stmt_rol->close();

$perfil_url = "#"; 
switch ($rol_usuario) {
    case 2: // ES ADMIN
        $perfil_url = "../PerfilAdministrador/PerfilAdministrador.php";
        break;
    case 3: // ES VENDEDOR
        $perfil_url = "../PerfilVendedor/PerfilVendedor.php";
        break;
    case 4: // ES CLIENTE
        $perfil_url = "../PerfilCliente/PerfilCliente.php";
        break;
    default:
        $perfil_url = "../PerfilCliente/PerfilCliente.php";
        break;
}

$avatar = base64_encode($usuario['avatar']);

require 'ObtenerListasDeseos.php'; // Incluir el archivo

// Obtener las listas públicas del usuario actual
$listas_deseos_publicas = obtenerListasDeseosPublicas($id_usuario, $conn);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Perfil de <?php echo htmlspecialchars($usuario['nombre_usuario']); ?></title>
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

    <h1 class="text-center">Perfil de <?php echo htmlspecialchars($usuario['nombre_usuario']); ?></h1>

    <!-- PERFIL Y CERRAR SESION A LA DERECHA -->
        <ul class="navbar-nav">
            <?php if ($rol_usuario == 4):?>
                <a class="nav-link" href="../Carrito/Carrito.php" title="Ver carrito">
                    <i class="bi bi-cart" style="font-size: 24px; color: white;"></i>
                </a>
            <?php endif; ?>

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
        <button type="button" class="btn btn-secondary mb-3" onclick="history.back()">← Volver</button>
        <div class="text-center perfil-avatar-container">
    
            <img src="data:image/jpeg;base64,<?php echo $avatar; ?>" alt="Avatar" class="perfil-avatar">
            <h2 class="perfil-username"><?php echo htmlspecialchars($usuario['nombre_usuario']); ?></h2>
        </div>

        <?php if (!$estadoperfil): ?>

            <div class="alert alert-info text-center">
                <i class="bi bi-file-lock-fill"></i> Este usuario tiene su perfil en privado.
            </div>
        <?php else: ?>
            <!-- Información básica del perfil público -->
    <div class="card mt-5 perfil-card">
        <div class="card-body perfil-container">
            
            <div class="info-group w-100 mb-3">
                <label>Nombre completo: <span><?php echo htmlspecialchars($usuario['nombre_completo']); ?></span></label>
            </div>

            <div class="info-group w-100 mb-3">
                <label>Fecha de nacimiento: <span><?php echo htmlspecialchars($usuario['fecha_nacimiento']); ?></span></label>
            </div>
            
            <div class="info-group w-100 mb-3">
                <label>Fecha en la que se unió: <span><?php echo htmlspecialchars($usuario['fecha_registro']); ?></span></label>
            </div>
            
            <div class="info-group w-100">
                <label>Rol: <span><?php echo htmlspecialchars($rol); ?></span></label>
            </div>
        </div>
    </div>

    <!-- Contenido según el rol -->
    <?php if ($rol === 'Cliente'): ?>
    <h4 class="mt-5 text-center perfil-section-title">LISTAS PÚBLICAS DE DESEOS</h4>
    <hr>
    <div class="row perfil-listas-container">
        <?php if (!empty($listas_deseos_publicas)): ?>
            <?php foreach ($listas_deseos_publicas as $lista): ?>
                <div class="col-md-6 col-lg-4">
                    <div class="card mb-4 perfil-lista-card">
                        <div class="card-body">
                            <h5 class="card-title perfil-lista-title"><?php echo htmlspecialchars($lista['nombre_lista']); ?></h5>
                            <p class="card-text perfil-lista-desc"><?php echo htmlspecialchars($lista['descripcion']); ?></p>
                            <div class="perfil-lista-productos">
                                <?php foreach ($lista['productos'] as $producto): ?>
                                    <div class="perfil-producto-item">
                                        <h6 class="perfil-producto-name"><?php echo htmlspecialchars($producto['nombre']); ?></h6>
                                        <p class="perfil-producto-desc"><?php echo htmlspecialchars($producto['descripcion']); ?></p>
                                         <?php if ($producto['tipo_venta'] === 'venta'): ?>
                                    <p class="perfil-producto-price"><strong>Precio:</strong> $<?php echo number_format($producto['precio'], 2); ?></p>
                                <?php else: ?>
                                    <p class="perfil-producto-price"><strong><em>Solo cotización</em></strong></p>
                                <?php endif; ?>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="col-12">
                <p class="text-center perfil-no-listas">No hay listas públicas disponibles.</p>
            </div>
        <?php endif; ?>
    </div>

    <?php elseif ($rol === 'Vendedor'): ?>
    <h4 class="mt-5 text-center perfil-section-title">PRODUCTOS PUBLICADOS</h4>
    <hr>
    <div class="row perfil-productos-container">
        <?php
        $query_productos = "SELECT * FROM productos WHERE vendedor = ? AND estado = 'autorizado' AND borrar = 0";
        $stmt = $conn->prepare($query_productos);
        $stmt->bind_param("i", $id_usuario);
        $stmt->execute();
        $result_productos = $stmt->get_result();

        if ($result_productos->num_rows > 0):
            while ($producto = $result_productos->fetch_assoc()): ?>
                <div class="col-md-6 col-lg-4">
                    <div class="card mb-4 perfil-producto-card">
                        <div class="card-body">
                            <h5 class="card-title perfil-producto-title"><?php echo htmlspecialchars($producto['nombre']); ?></h5>
                            <div class="perfil-producto-info">
                                <p class="card-text"><?php echo htmlspecialchars($producto['descripcion']); ?></p>
                                <?php if ($producto['tipo_venta'] === 'venta'): ?>
                                    <p class="perfil-producto-price"><strong>Precio:</strong> $<?php echo number_format($producto['precio'], 2); ?></p>
                                <?php else: ?>
                                    <p class="perfil-producto-price"><strong><em>Solo cotización</em></strong></p>
                                <?php endif; ?>
                            </div>
                            <a href="../DetallesProducto/DetallesProducto.php?id=<?php echo $producto['id_producto']; ?>" class="btn perfil-producto-btn">
                                Ver producto
                            </a>
                        </div>
                    </div>
                </div>
            <?php endwhile;
        else: ?>
            <div class="col-12">
                <p class="text-center perfil-no-products">Aún no hay productos publicados.</p>
            </div>
        <?php endif; ?>
    </div>

    <?php elseif ($rol === 'Administrador'): ?>
    <h4 class="mt-5 text-center perfil-section-title">PRODUCTOS AUTORIZADOS</h4>
    <hr>
    <div class="row perfil-productos-container">
    <?php
    $query_productos = "SELECT * FROM productos WHERE id_adminautorizado = ?";
    $stmt = $conn->prepare($query_productos);
    $stmt->bind_param("i", $id_usuario);
    $stmt->execute();
    $result_productos = $stmt->get_result();

    if ($result_productos->num_rows > 0):
        while ($producto = $result_productos->fetch_assoc()): ?>
            <div class="col-md-6 col-lg-4">
                <div class="card mb-4 perfil-producto-card">
                    <div class="card-body">
                        <h5 class="card-title perfil-producto-title"><?php echo htmlspecialchars($producto['nombre']); ?></h5>
                        <div class="perfil-producto-info">
                            <p class="card-text"><?php echo htmlspecialchars($producto['descripcion']); ?></p>
                            <?php if ($producto['tipo_venta'] === 'venta'): ?>
                                    <p class="perfil-producto-price"><strong>Precio:</strong> $<?php echo number_format($producto['precio'], 2); ?></p>
                                <?php else: ?>
                                    <p class="perfil-producto-price"><strong><em>Solo cotización</em></strong></p>
                                <?php endif; ?>
                        </div>
                        <a href="../DetallesProducto/DetallesProducto.php?id=<?php echo $producto['id_producto']; ?>" class="btn perfil-producto-btn">
                            Ver producto
                        </a>
                    </div>
                </div>
            </div>
        <?php endwhile;
    else: ?>
        <div class="col-12">
            <p class="text-center perfil-no-products">Aún no hay productos autorizados por este administrador.</p>
        </div>
        <?php endif; ?>
    </div>
<?php endif; ?>

        <?php endif; ?>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

