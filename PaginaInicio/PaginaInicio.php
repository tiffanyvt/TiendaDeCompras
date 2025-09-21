<?php
require '../ConexionDB.php';
session_start();

// CERRAR SESION
if (isset($_GET['logout'])) {
    session_unset();
    session_destroy();
    header("Location: ../Login/Login.php");
    exit;
}

// INICIAR SESION
if (!isset($_SESSION['nombre_usuario'])) {
    header("Location: ../Login/Login.php");
    exit;
}

$nombre_usuario = $_SESSION['nombre_usuario'];
$imagen_usuario = null;
$rol_usuario = null;

$query = "SELECT id, avatar, rol_id FROM usuarios WHERE nombre_usuario = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("s", $nombre_usuario);
$stmt->execute();
$stmt->bind_result($id_usuario, $imagen_usuario, $rol_usuario);
$stmt->fetch();
$stmt->close();

$imagen_base64 = $imagen_usuario ? "data:image/png;base64," . base64_encode($imagen_usuario) : "User.jpg"; 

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
        $perfil_url = "../PerfilCliente/PerfilCliente.php"; // SI NO TIENE ROL DEFINIDO, VA AL PERFIL DE CLIENTE
        break;
}

// PRODUCTOS SIN DUPLICADOS 
$query = "
    SELECT p.id_producto, p.nombre, p.tipo_venta, p.cantidad, p.precio, pi.contenido AS contenido, p.vendedor AS id_usuario
    FROM productos p
    LEFT JOIN imagenes pi ON p.id_producto = pi.id_producto
    WHERE p.estado = 2 AND p.cantidad > 0 AND p.borrar = 0   
    ORDER BY p.id_producto, pi.id_imagen
";

$stmt = $conn->prepare($query);
$stmt->execute();
$result = $stmt->get_result();
$productos = [];
while ($row = $result->fetch_assoc()) {
    $productos[$row['id_producto']]['id_producto'] = $row['id_producto'];
    $productos[$row['id_producto']]['nombre'] = $row['nombre'];
    $productos[$row['id_producto']]['tipo_venta'] = $row['tipo_venta'];
    $productos[$row['id_producto']]['cantidad'] = $row['cantidad'];
    $productos[$row['id_producto']]['precio'] = $row['precio'];
    $productos[$row['id_producto']]['imagenes'][] = $row['contenido'];
    $productos[$row['id_producto']]['id_usuario'] = $row['id_usuario'];
}
$stmt->close();

// FILTRO DE BUSQUEDA EN LOS PRODUCTOS
$search_results = [];
if (isset($_GET['search'])) {
    $search_term = "%" . $_GET['search'] . "%";
    $filter = $_GET['filter'] ?? '';
    $sort_order = $_GET['sort_order'] ?? '';

    $query = "SELECT * FROM (
        SELECT id_producto AS id, nombre, '' AS nombre_usuario, descripcion, precio, valoracion, 'producto' AS tipo 
        FROM productos
        WHERE (nombre LIKE ?) 
               AND estado = 'autorizado' 
               AND cantidad > 0 
               AND borrar = 0
        UNION
        SELECT id AS id, nombre_completo AS nombre, nombre_usuario, '' AS descripcion, NULL AS precio, NULL AS valoracion, 'usuario' AS tipo 
        FROM usuarios
        WHERE (nombre_completo LIKE ? OR nombre_usuario LIKE ?) 
        AND (estado_admin IS NULL OR estado_admin = 1)
      ) AS combined";


    if ($filter === 'productos') {
        $query .= " WHERE tipo = 'producto'";
    } elseif ($filter === 'usuarios') {
        $query .= " WHERE tipo = 'usuario'";
    }
    if ($sort_order === 'precio_asc') {
        $query .= " ORDER BY precio ASC";
    } elseif ($sort_order === 'precio_desc') {
        $query .= " ORDER BY precio DESC";
    } elseif ($sort_order === 'mejor_calificados') {
        $query .= " ORDER BY valoracion DESC";
    }

    $stmt = $conn->prepare($query);
    $stmt->bind_param("sss", $search_term, $search_term, $search_term);
    $stmt->execute();
    $search_results = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    $stmt->close();
}

?>


<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Link 2 Shop</title>
    <link rel="stylesheet" href="PaginaDeInicio.css">
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</head>

<body>
<!--..............NAVBAR............-->
<nav class="navbar navbar-expand-lg">
    <a class="navbar-brand" href="../PaginaInicio/PaginaInicio.php">
        <img src="../link2shop.png" alt="Logo">
    </a>

    <div class="collapse navbar-collapse" id="navbarNav">

        <!-- BUSQUEDA CENTRADA -->
        <form class="form" method="get" action="">
            <input class="input-search" type="search" name="search" placeholder="Busca productos o usuarios" aria-label="Buscar" value="<?php echo htmlspecialchars($_GET['search'] ?? ''); ?>">

            <select class="custom-select" name="filter">
                <option value="">Sin filtro</option>
                <option value="usuarios" <?php echo (isset($_GET['filter']) && $_GET['filter'] === 'usuarios') ? 'selected' : ''; ?>>Usuarios</option>
                <option value="productos" <?php echo (isset($_GET['filter']) && $_GET['filter'] === 'productos') ? 'selected' : ''; ?>>Productos</option>
            </select>

            <select class="custom-select" name="sort_order">
                <option value="">Ordenar por:</option>
                <option value="mejor_calificados" <?php echo (isset($_GET['sort_order']) && $_GET['sort_order'] === 'mejor_calificados') ? 'selected' : ''; ?>>Mejor calificados</option>
                <option value="precio_asc" <?php echo (isset($_GET['sort_order']) && $_GET['sort_order'] === 'precio_asc') ? 'selected' : ''; ?>>Menor a mayor precio</option>
                <option value="precio_desc" <?php echo (isset($_GET['sort_order']) && $_GET['sort_order'] === 'precio_desc') ? 'selected' : ''; ?>>Mayor a menor precio</option>
            </select>

            <button class="btn-buscar" type="submit">
                <i class="bi bi-search"></i>
            </button>
        </form>

        <!-- PERFIL Y CERRAR SESION A LA DERECHA -->
        <ul class="navbar-nav">
            <?php if ($rol_usuario == 4): ?>
                <a class="nav-link" href="../Carrito/Carrito.php" title="Ver carrito">
                    <i class="bi bi-cart" style="font-size: 24px; color: white;"></i>
                </a>
            <?php endif; ?>

            <?php if ($rol_usuario == 3): ?>
                <a class="nav-link" href="../ChatCotizacion/ListaDeClientes.php" title="Ver chats">
                    <i class="bi bi-chat-dots" style="font-size: 24px; color: white;"></i>
                </a>
            <?php endif; ?>

            <li class="nav-item">
                <a class="nav-link" title="Perfil y acciones" href="<?php echo $perfil_url; ?>">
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

<?php if (!isset($_GET['search']) || empty($_GET['search'])): ?>
    <section class="hero text-center text-white d-flex align-items-center" style="background-image: url('tienda-online.jpg');">

        <div class="container">
            <h1 class="lead">¡Explora, compra y cotiza todo lo que necesitas en minutos!</h1>
        </div>

    </section>
<?php endif; ?>

    <!--..........ESPACIO PARA LOS PRODUCTOS-->
    
    <?php if (!isset($_GET['search']) || empty($_GET['search'])): ?>
        

    <div class="container-productos">
        <div class="row" id="product-section">

        <?php foreach ($productos as $producto): ?>

        <?php //FOTO PRINCIPAL DEL PRODUCTO
        if (!empty($producto['imagenes'])) {
            $imagen_base64 = base64_encode($producto['imagenes'][0]);
            $imagen_src = "data:image/jpeg;base64," . $imagen_base64;
        } else {
            $imagen_src = 'no-product.jpeg'; 
        }
        ?>

    <div class="col-container">
        <div class="card">
            <img src="<?php echo $imagen_src; ?>" class="card-img-top" alt="<?php echo htmlspecialchars($producto['nombre']); ?>">

            <div class="card-body">
                <h4 class="card-title"><?php echo htmlspecialchars($producto['nombre']); ?></h4>
                <?php if ($producto['tipo_venta'] === 'venta'): ?>
                    <p class="card-text"><b>$ <?php echo number_format($producto['precio'], 2, ',', '.'); ?> MXN</b></p>
                <?php endif; ?>
                <p class="card-text">Disponible: <?php echo $producto['cantidad']; ?></p>
                <p class="card-text">Tipo: <?php echo $producto['tipo_venta'] == 'venta' ? 'Venta' : 'Cotización'; ?></p>
                <a href="../DetallesProducto/DetallesProducto.php?id=<?php echo $producto['id_producto']; ?>" class="btn-ver-mas">VER MÁS</a>

                <?php if ($rol_usuario == 4): // CLIENTE ?>
                <?php if ($producto['tipo_venta'] === 'venta'): ?>
                    <a href="AgregarAlCarrito.php?id=<?php echo $producto['id_producto']; ?>" class="btn-agregar-carrito">Agregar al carrito</a>
                <?php elseif ($producto['tipo_venta'] === 'cotizacion'): ?>
                    <!-- Botón de chat o cotización -->
                <?php endif; ?>

                <button class="btn-add-to-wishlist" data-product-id="<?php echo $producto['id_producto']; ?>">Agregar a la lista de deseo</button>

            <?php elseif ($rol_usuario == 3): // VENDEDOR ?>
                <?php if ($producto['id_usuario'] == $id_usuario): ?>
                    <a href="../PerfilVendedor/PerfilVendedor.php#productos-publicados-tab" class="btn-editar-propio" style="color: #340856; text-align:center;">Ver en mis productos</a>
                <?php endif; ?>
            <?php endif; ?>


            </div>
        </div>
    </div>

    <div class="modal fade" id="wishlistModal" tabindex="-1" aria-labelledby="wishlistModalLabel" aria-hidden="true">

        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="wishlistModalLabel">LISTAS DE DESEO</h5>
            </div>

            <div class="modal-body">
                <div id="existingLists">
                    <h6>LISTAS CREADAS:</h6>
                    <ul class="list-group" id="list-group-wishlist">
                        
                    <!--LISTAS QUE EL USER YA CREÓ-->

                    </ul>
                </div>

                <hr>

                <!-- SI SON NUEVAS-->
                <h6>NUEVA LISTA:</h6>

                <form id="newWishlistForm">
                    <div class="form-group">
                        <input type="text" id="newListName" name="newListName" class="form-control" placeholder="Nombre de la lista" required>
                    </div>

                    <div class="form-group">
                        <textarea id="newListDescription" name="newListDescription" class="form-control"  placeholder="Descripción" required></textarea>
                    </div>

                            <div class="form-group">
                    <label for="newestadolista">Visibilidad de la lista</label>
                    <select id="newestadolista" name="newestadolista" class="form-control">
                        <option value="1">Pública</option>
                        <option value="0">Privada</option>
                    </select>
                </div>
                    <button type="submit" class="btn-crear-lista">Guardar</button>
                    
                </form>

            </div>

        </div>
    </div>
</div>

<?php endforeach; ?>
             
<?php 
// Consulta para productos recomendados (mejor valorados)
$query_recomendados = "
    SELECT p.id_producto, p.nombre, p.tipo_venta, p.cantidad, p.precio, p.valoracion, 
           (SELECT contenido FROM imagenes WHERE id_producto = p.id_producto LIMIT 1) AS contenido, 
           p.vendedor AS id_usuario
    FROM productos p
    WHERE p.estado = 2 AND p.cantidad > 0 AND p.borrar = 0 AND p.valoracion > 0
    ORDER BY p.valoracion DESC
    LIMIT 4
";

$stmt_recomendados = $conn->prepare($query_recomendados);
if (!$stmt_recomendados) {
    die("Error en la consulta: " . $conn->error);
}
$stmt_recomendados->execute();
$result_recomendados = $stmt_recomendados->get_result();
$productos_recomendados = [];

while ($row = $result_recomendados->fetch_assoc()) {
    $productos_recomendados[$row['id_producto']] = $row;
}
$stmt_recomendados->close();
?>
    
    <marquee>PRODUCTOS MÁS RECOMENDADOS</marquee>
    <div class="container-productos">
        <div class="row">
            <?php foreach ($productos_recomendados as $producto): ?>
                <?php 
                // Imagen del producto
                $imagen_src = !empty($producto['contenido']) ? 
                    "data:image/jpeg;base64," . base64_encode($producto['contenido']) : 
                    'no-product.jpeg';
                ?>
                
                <div class="col-container">
                    <div class="card">
                        <img src="<?php echo $imagen_src; ?>" class="card-img-top" alt="<?php echo htmlspecialchars($producto['nombre']); ?>">
                        
                        <div class="card-body">
                            <h4 class="card-title"><?php echo htmlspecialchars($producto['nombre']); ?></h4>
                            <?php if ($producto['tipo_venta'] === 'venta'): ?>
                                <p class="card-text"><b>$ <?php echo number_format($producto['precio'], 2, ',', '.'); ?> MXN</b></p>
                            <?php endif; ?>
                            <p class="card-text">Valoración: <?php echo number_format($producto['valoracion'], 1); ?>/5</p>
                            <p class="card-text">Disponible: <?php echo $producto['cantidad']; ?></p>
                            <p class="card-text">Tipo: <?php echo $producto['tipo_venta'] == 'venta' ? 'Venta' : 'Cotización'; ?></p>
                            <a href="../DetallesProducto/DetallesProducto.php?id=<?php echo $producto['id_producto']; ?>" class="btn-ver-mas">VER MÁS</a>
                            
                            <?php if ($rol_usuario == 4): // CLIENTE ?>
                                <?php if ($producto['tipo_venta'] === 'venta'): ?>
                                    <a href="AgregarAlCarrito.php?id=<?php echo $producto['id_producto']; ?>" class="btn-agregar-carrito">Agregar al carrito</a>
                                <?php elseif ($producto['tipo_venta'] === 'cotizacion'): ?>
                                    <!-- Botón de chat o cotización -->
                                <?php endif; ?>
                                <button class="btn-add-to-wishlist" data-product-id="<?php echo $producto['id_producto']; ?>">Agregar a la lista de deseo</button>
                            <?php elseif ($rol_usuario == 3): // VENDEDOR ?>
                                <?php if ($producto['id_usuario'] == $id_usuario): ?>
                                    <a href="../PerfilVendedor/PerfilVendedor.php#productos-publicados-tab" class="btn-editar-propio" style="color: #340856; text-align:center;">Ver en mis productos</a>
                                <?php endif; ?>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>
</div>
<?php endif; ?>
    <hr>
    
    <?php if (isset($_GET['search']) && !empty($_GET['search'])): ?>
    <div class="container-resultados">
    <h3>Resultados:</h3>
    <div class="row">
        <?php if (!empty($search_results)): ?>
            <?php foreach ($search_results as $result): ?>
                <div class="col-r">
                    <div class="cards">
                        <?php if ($result['tipo'] === 'producto'): ?>
                            <div class="card-body">
                                <h5 class="card-title"><?php echo htmlspecialchars($result['nombre']); ?></h5>
                                <?php if ($result['precio'] !== null): ?>
                                    <p class="card-text">$ <?php echo number_format($result['precio'], 2); ?></p>
                                <?php endif; ?>
                                <p class="card-text"><strong>Valoración:</strong> <?php echo htmlspecialchars($result['valoracion']); ?></p>
                                <a href="../DetallesProducto/DetallesProducto.php?id=<?php echo $result['id']; ?>" class="btn-ver-mas-b">VER MÁS</a>
                            </div>

                        <?php elseif ($result['tipo'] === 'usuario'): ?>
                            <div class="card-body">
                                <h5 class="card-title">
                                    <?php echo htmlspecialchars($result['nombre']); ?>
                                </h5>
                                <small class="text-muted">[@<?php echo htmlspecialchars($result['nombre_usuario']); ?>]</small>
                                <a href="../Perfiles/UsuarioPerfil.php?id=<?php echo $result['id']; ?>" class="btn-ver-perfil">VER SU PERFIL</a>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endforeach; ?>

        <?php else: ?>
            <p class="no-result">No hay resultados.</p>
        <?php endif; ?>

    </div>
</div>
<?php endif; ?>

    <script>
     const productos = <?php echo json_encode($productos); ?>;
    </script>
    <script src="scripts.js"></script>
</body>
</html>