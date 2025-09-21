<?php
require '../ConexionDB.php';
session_start();

// Verificar si el usuario ha iniciado sesión
if (!isset($_SESSION['id'])) {
    header("Location: ../Login/Login.php");
    exit;
}

// Verificar si se pasó el ID de la lista como parámetro
if (!isset($_GET['id_lista'])) {
    echo "ID de lista no proporcionado.";
    exit;
}

$id_lista = $_GET['id_lista'];
$usuario_id = $_SESSION['id'];

// Verificar que la lista pertenece al usuario o es pública
$query_lista = "SELECT nombre_lista, descripcion, estadolista 
                FROM listas_deseos 
                WHERE id_lista = ? AND (id_usuario = ? OR estadolista = 1)";
$stmt = $conn->prepare($query_lista);
$stmt->bind_param("ii", $id_lista, $usuario_id);
$stmt->execute();
$result_lista = $stmt->get_result();

if ($result_lista->num_rows === 0) {
    echo "No tienes permiso para ver esta lista o no existe.";
    exit;
}

$lista = $result_lista->fetch_assoc();

// Obtener los productos de la lista
$query_productos = "SELECT p.id_producto, p.nombre, p.descripcion, p.precio, p.valoracion, p.tipo_venta
                    FROM listas_deseos_productos ldp
                    JOIN productos p ON ldp.id_producto = p.id_producto
                    WHERE ldp.id_lista = ?";
$stmt = $conn->prepare($query_productos);
$stmt->bind_param("i", $id_lista);
$stmt->execute();
$result_productos = $stmt->get_result();

$nombre_usuario = $_SESSION['nombre_usuario'];
// Consultar la información del usuario desde la base de datos
$query = "SELECT * FROM usuarios WHERE nombre_usuario = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("s", $nombre_usuario);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 1) {
    $usuario = $result->fetch_assoc();
} else {
    echo "Error: Usuario no encontrado.";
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

// Convertir la imagen binaria en base64 para mostrarla en el HTML
$imagen_base64 = $imagen_usuario ? "data:image/png;base64," . base64_encode($imagen_usuario) : "default_profile.png"; // Usar una imagen predeterminada si no hay imagen en la BD


?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lista de deseos: <?php echo htmlspecialchars($lista['nombre_lista']); ?></title>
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
        
    <h1 class="text-center">Perfil de Cliente</h1>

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
        
        <button type="button" class="btn btn-secondary mb-3" onclick="history.back()">← Volver</button>
        <hr>
        
        <h1 style="margin-top: 5px; text-align:center; color:#340856;"><?php echo htmlspecialchars($lista['nombre_lista']); ?></h1>
        <p><?php echo htmlspecialchars($lista['descripcion']); ?></p>

        <h3>Productos en esta lista:</h3>

        <?php if ($result_productos->num_rows > 0): ?>
            <div class="row">
                <?php while ($producto = $result_productos->fetch_assoc()): ?>
                    <div class="col-md-4">
    <div class="card mb-4">
        <div class="card-body">
            <h5 class="card-title"><?php echo htmlspecialchars($producto['nombre']); ?></h5>
            <p class="card-text"><?php echo htmlspecialchars($producto['descripcion']); ?></p>
              <?php if ($producto['tipo_venta'] !== 'cotizacion'): ?>
                    <p><strong>Precio:</strong> $<?php echo number_format($producto['precio'], 2); ?></p>
                <?php else: ?>
                    <p><strong><em>Solo cotización</em></strong></p>
                <?php endif; ?>
            <a href="../DetallesProducto/DetallesProducto.php?id=<?php echo $producto['id_producto']; ?>" 
            class="btn btn-sm btn-ver-producto">Ver Producto</a>
            <!-- Botón para eliminar el producto de la lista -->
            <a href="EliminarProductoLista.php?id_lista=<?php echo $id_lista; ?>&id_producto=<?php echo $producto['id_producto']; ?>" 
            class="btn btn-sm btn-eliminar" 
            onclick="return confirm('¿Estás seguro de eliminar este producto?');">Eliminar</a>
        </div>
    </div>
</div>

                <?php endwhile; ?>
            </div>
        <?php else: ?>
            <p>No hay productos en esta lista.</p>
        <?php endif; ?>
    </div>
</body>
</html>
