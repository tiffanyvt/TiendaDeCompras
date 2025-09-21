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

if (isset($_GET['id'])) {
    $id_producto = $_GET['id'];
} else {
    header("Location: ../PaginaInicio/PaginaInicio.php");
    exit;
}

$nombre_usuario = $_SESSION['nombre_usuario'];
$imagen_usuario = null;

$query = "SELECT avatar, rol_id FROM usuarios WHERE nombre_usuario = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("s", $nombre_usuario);
$stmt->execute();
$stmt->bind_result($imagen_usuario, $rol_usuario);
$stmt->fetch();
$stmt->close();

$imagen_base64 = $imagen_usuario ? "data:image/png;base64," . base64_encode($imagen_usuario) : "default_profile.png"; // Imagen predeterminada si no hay avatar

$perfil_url = "#"; // URL predeterminada
switch ($rol_usuario) {
    case 2: // Administrador
        $perfil_url = "../PerfilAdministrador/PerfilAdministrador.php";
        break;
    case 3: // Vendedor
        $perfil_url = "../PerfilVendedor/PerfilVendedor.php";
        break;
    case 4: // Cliente
        $perfil_url = "../PerfilCliente/PerfilCliente.php";
        break;
    default:
        $perfil_url = "../PerfilCliente/PerfilCliente.php"; 
        break;
}

$query = "SELECT * FROM productos WHERE id_producto = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("i",  $id_producto);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 1) {
    $producto = $result->fetch_assoc();
} else {
    echo "El producto no fue encontrado.";
    exit;
}

$query_images = "SELECT * FROM imagenes WHERE id_producto = ?";
$stmt = $conn->prepare($query_images);
$stmt->bind_param("i",  $id_producto);
$stmt->execute();
$result_images = $stmt->get_result();

$query_vendedor = "SELECT id, nombre_usuario, nombre_completo FROM usuarios WHERE id = ?";
$stmt = $conn->prepare($query_vendedor);
$stmt->bind_param("i", $producto['vendedor']);
$stmt->execute();
$result_vendedor = $stmt->get_result();
$vendedor = $result_vendedor->fetch_assoc();

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Link 2 Shop : <?php echo htmlspecialchars($producto['nombre']); ?></title>
    <link rel="stylesheet" href="DetallesProducto.css">
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
    <style>
        
.btn-add-to-wishlist {
    background-color: #d3d3d3; /* gris claro */
    color: #333;
}

.btn-add-to-wishlist:hover {
    background-color: #bcbcbc;
}

    </style>
</head>
<body>

<!--..............NAVBAR............-->
<nav class="navbar navbar-expand-lg">
    <a class="navbar-brand" href="../PaginaInicio/PaginaInicio.php">
        <img src="../link2shop.png" alt="Logo">
    </a>

    <div class="collapse navbar-collapse" id="navbarNav">
        <!-- PERFIL Y CERRAR SESION A LA DERECHA -->
        <ul class="navbar-nav">
            
            <?php if ($rol_usuario == 4): // Solo mostrar carrito para clientes ?>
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

    <div class="container mt-5">
        <button type="button" class="btn btn-secondary mb-3" onclick="history.back()">← Volver</button>
        <div class="product-container">

        <div class="gallery-container">
             <div class="thumbnails">
                <?php
                $media_items = [];
                mysqli_data_seek($result_images, 0); // Reiniciar el puntero por si ya fue recorrido

                
                while ($imagen = $result_images->fetch_assoc()) {
                    $media_items[] = [
                        'type' => 'image',
                        'content' => 'data:image/jpeg;base64,' . base64_encode($imagen['contenido'])
                    ];
                }

                 if (!empty($producto['video'])) {
                    $media_items[] = [
                        'type' => 'video',
                        'content' => htmlspecialchars($producto['video'])
                    ];
                }
                
                // Miniaturas
                foreach ($media_items as $index => $media) {
                    if ($media['type'] === 'image') {
                        echo '<img class="' . ($index === 0 ? 'active' : '') . '" src="' . $media['content'] . '" onclick="showMedia(' . $index . ')">';
                    } elseif ($media['type'] === 'video') {
                        echo '<video class="' . ($index === 0 ? 'active' : '') . '" onclick="showMedia(' . $index . ')">
                                <source src="' . $media['content'] . '" type="video/mp4">
                            </video>';
                    }
                }
                ?>
            </div>

              <div class="main-media" id="mainMedia">
                        <?php
                        if (count($media_items) > 0) {
                            $first = $media_items[0];
                            if ($first['type'] === 'image') {
                                echo '<img src="' . $first['content'] . '">';
                            } else {
                                echo '<video controls autoplay>
                                        <source src="' . $first['content'] . '" type="video/mp4">
                                    </video>';
                            }
                        }
                        ?>
                    </div>
             </div>

    <div class="product-info">

    <h1><?php echo htmlspecialchars($producto['nombre']); ?></h1>
    <hr>
    <p><?php echo htmlspecialchars($producto['descripcion']); ?> | <strong>Categoría:</strong> <?php echo htmlspecialchars($producto['categoria']); ?></p>
    <hr>

    <p><strong>Vendido por:</strong> 
        <a href="../Perfiles/UsuarioPerfil.php?id=<?php echo $vendedor['id']; ?>" class="el-vendedor">
            <?php echo htmlspecialchars($vendedor['nombre_completo']); ?>
            <small class="text-muted">[@<?php echo htmlspecialchars($vendedor['nombre_usuario']); ?>]</small>
        </a>
    </p>
    
    <?php if ($producto['cantidad'] > 0): ?>
        <p><strong>Disponible:</strong> <?php echo $producto['cantidad']; ?></p>
    <?php else: ?>
        <p class="availability"><strong>El producto no se encuentra disponible por el momento.</strong></p>
    <?php endif; ?>

    <p><strong>Valoración:</strong> <?php echo $producto['valoracion']; ?>/5</p>

    <?php
    $isOwner = ($vendedor['nombre_usuario'] === $nombre_usuario);
    ?>
    <?php if ($rol_usuario == 3 && $isOwner): ?>
        <!-- Vendedor viendo su propio producto -->
    <a href="../PerfilVendedor/PerfilVendedor.php#productos-publicados" class="btn-editar-propio" style="color: #340856; text-align:center;">Ver mis productos</a>

    <?php elseif ($rol_usuario == 4): ?>
        <!-- Cliente puede comprar -->
        <?php if ($producto['tipo_venta'] === 'venta'): ?>
            <p class="price">$ <?php echo number_format($producto['precio'], 2); ?> MXN</p>
            <!-- Formulario para agregar al carrito -->
            <form action="AgregarAlCarrito.php" method="POST">
                <input type="hidden" name="id_producto" value="<?php echo $id_producto; ?>">
                <div class="form-group">
                    <label for="cantidad">Cantidad:</label>
                    <input type="number" id="cantidad" name="cantidad" class="form-control" value="1" 
                        min="1" max="<?php echo $producto['cantidad']; ?>" required>
                </div>
                <button type="submit" class="btn-agregar-carrito">Agregar al carrito</button>
            </form>
        <?php else: ?>
            <p><strong>COTIZACIÓN SOLAMENTE</strong></p>
        <?php endif; ?>
         <!-- Botón para agregar a la lista de deseo -->
       <button class="btn-add-to-wishlist" data-product-id="<?php echo $producto['id_producto']; ?>">Agregar a la lista de deseo</button>
    <?php endif; ?>

        <!-- CHAT: visible para cliente y vendedor -->
       <?php if ($producto['tipo_venta'] === 'cotizacion' && $rol_usuario == 4): ?>
            <hr>
            <button class="btn-chat" 
                    onclick="window.location.href='../ChatCotizacion/ChatCotizacion.php?producto=<?php echo $id_producto; ?>';">
                CHAT <i class="bi bi-chat-dots"></i>
            </button>
        <?php endif; ?>
</div>

<div class="comment-section">
    <h4>COMENTARIOS</h4>
    <hr>
    <?php
    
    $query_comments = "SELECT cp.comentario, cp.valoracion, cp.fecha_comentario, u.nombre_usuario, u.nombre_completo, u.id AS id_usuario 
                       FROM comentarios_productos cp
                       JOIN usuarios u ON cp.id_usuario = u.id
                       WHERE cp.id_producto = ?";

    $stmt = $conn->prepare($query_comments);
    $stmt->bind_param("i", $id_producto);
    $stmt->execute();
    $result_comments = $stmt->get_result();

    if ($result_comments->num_rows > 0): ?>
        <ul class="list-group">
            <?php while ($comentario = $result_comments->fetch_assoc()): ?>
                <li class="list-group-item">
                    <strong>
                        <a href="../Perfiles/UsuarioPerfil.php?id=<?php echo $comentario['id_usuario']; ?>" class="el-cliente">
                            <?php echo htmlspecialchars($comentario['nombre_completo']); ?>
                            <small class="text-muted">[@<?php echo htmlspecialchars($comentario['nombre_usuario']); ?>]</small>
                        </a>
                    </strong>
                    <p><strong>Valoración:</strong> <?php echo htmlspecialchars($comentario['valoracion']); ?>/5</p>
                    <p><?php echo htmlspecialchars($comentario['comentario']); ?></p>
                    <span class="text-muted">(<?php echo htmlspecialchars($comentario['fecha_comentario']); ?>)</span>
                </li>
            <?php endwhile; ?>
        </ul>
    <?php else: ?>
        <p>No hay comentarios.</p>
    <?php endif; ?>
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

    <script>
    const mediaItems = <?php echo json_encode($media_items); ?>;
    const mainMedia = document.getElementById('mainMedia');
    const thumbnails = document.querySelectorAll('.thumbnails img, .thumbnails video');

    function showMedia(index) {
        // Quitar clase activa de todas
        thumbnails.forEach(t => t.classList.remove('active'));
        thumbnails[index].classList.add('active');

        const media = mediaItems[index];
        if (media.type === 'image') {
            mainMedia.innerHTML = `<img src="${media.content}" alt="Imagen principal">`;
        } else {
            mainMedia.innerHTML = `
                <video controls autoplay>
                    <source src="${media.content}" type="video/mp4">
                    Tu navegador no soporta el video.
                </video>`;
        }
    }
    </script>
    <script src="script.js"></script>
</body>
</html>