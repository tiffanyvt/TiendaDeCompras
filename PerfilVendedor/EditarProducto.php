<?php
require '../ConexionDB.php';
session_start();

if (!isset($_GET['id'])) {
    header("Location: perfil_vendedor.php");
    exit;
}

$id_producto = $_GET['id'];

$query = "SELECT * FROM productos WHERE id_producto = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $id_producto);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 1) {
    $producto = $result->fetch_assoc();
} else {
    echo "El producto no fue encontrado.";
    exit;
}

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
} else {
    echo "El usuario no fue encontrado.";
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

$categoriaActual = $producto['categoria'];
$stmt = $conn->prepare("SELECT descripcion FROM categorias WHERE nombre = ?");
$stmt->bind_param("s", $categoriaActual);
$stmt->execute();
$stmt->bind_result($descripcionCategoria);
$stmt->fetch();
$stmt->close();

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar producto</title>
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
        <h1 style="margin-top: 5px; text-align:center; color:#340856;">Editar producto</h1>

        <hr>
        <button type="button" class="btn btn-secondary mb-3" onclick="history.back()">← Volver</button>

        
        <form method="POST" action="ActualizarProducto.php" class="border p-4" enctype="multipart/form-data">
            <input type="hidden" name="id_producto" value="<?php echo $producto['id_producto']; ?>">

            <div class="form-group">
                <label for="nombreProducto">Nombre del producto:</label>
                <input type="text" class="form-control" id="nombreProducto" name="nombreProducto" value="<?php echo htmlspecialchars($producto['nombre']); ?>" required>
            </div>

            <div class="form-group">
                <label for="descripcionProducto">Descripción del producto:</label>
                <textarea class="form-control" id="descripcionProducto" name="descripcionProducto" rows="4" required><?php echo htmlspecialchars($producto['descripcion']); ?></textarea>
            </div>

            <div class="form-group">
                <label for="imagenesProducto">Imágenes del producto (mínimo: 3):</label>
                <input type="file" class="form-control-file" id="imagenesProducto" name="imagenesProducto[]" accept="image/*" multiple>
            </div>

            <div class="form-group">
                <label for="videoProducto">Video del producto (mínimo: 1):</label>
                <input type="file" class="form-control-file" id="videoProducto" name="videoProducto" accept="video/*">
            </div>

            <div class="form-group form-check">
                <input type="checkbox" class="form-check-input" id="tipoVenta" name="tipoVenta" title="Producto tipo venta" value="venta" <?php if ($producto['tipo_venta'] == 'venta') echo 'checked'; ?>>
                <label class="form-check-label" for="tipoVenta">Es un producto tipo venta</label>
            </div>

            <div class="form-group">
                <label for="precioProducto">Precio del producto:</label>
                <input type="number" class="form-control" id="precioProducto" name="precioProducto" value="<?php echo $producto['precio']; ?>" step="0.01" min="0" <?php if ($producto['tipo_venta'] != 'venta') echo 'disabled'; ?>>
            </div>

            <div class="form-group">
                <label for="cantidadProducto">Cantidad disponible del producto:</label>
                <input type="number" class="form-control" id="cantidadProducto" name="cantidadProducto" value="<?php echo $producto['cantidad']; ?>" min="0" <?php if ($producto['tipo_venta'] != 'venta') echo 'disabled'; ?>>
            </div>

            <div class="form-group">
                <label for="categoriaProducto">Categoría del producto:</label>
                <select class="form-control" id="categoriaProducto" name="categoriaProducto" required>
                    <option value="<?php echo $producto['categoria']; ?>" selected><?php echo $producto['categoria']; ?></option>
                    
                        <!--LAS DE LA BD-->

                    <?php 

                    $categorias = $conn->query("SELECT nombre, descripcion FROM categorias");
                    while ($categoria = $categorias->fetch_assoc()) {
                        echo "<option value='{$categoria['nombre']}' data-descripcion='" . htmlspecialchars($categoria['descripcion']) . "'>{$categoria['nombre']}</option>";
                    }
                    ?>
                    <option value="nueva">Crear una nueva categoría</option>
                </select>
            </div>

            <div id="nuevaCategoriaContainer" style="display: none;">
                <div class="form-group">
                    <label for="nombreNuevaCategoria">Nombre de la nueva categoría:</label>
                    <input type="text" class="form-control" id="nombreNuevaCategoria" name="nombreNuevaCategoria">
                </div>
                <div class="form-group">
                    <label for="descripcionNuevaCategoria">Descripción de la nueva categoría:</label>
                    <textarea class="form-control" id="descripcionNuevaCategoria" name="descripcionNuevaCategoria" rows="3"></textarea>
                </div>
            </div>

            <!--<div class="form-group">
                <textarea class="form-control" id="descripcionCategoria" name="descripcionCategoria" rows="3" readonly><?php echo htmlspecialchars($producto['categoria']); ?></textarea>
            </div>-->

            <div class="form-group">
            <textarea class="form-control" id="descripcionCategoria" name="descripcionCategoria" rows="3" readonly><?php echo htmlspecialchars($descripcionCategoria); ?></textarea>
            </div>

            <button type="submit" class="btn-guardar-edit-producto">Guardar</button>
        </form>
        
    </div>

    <script>
        document.getElementById('tipoVenta').addEventListener('change', function () {
            const isChecked = this.checked;
            document.getElementById('precioProducto').disabled = !isChecked;
            document.getElementById('cantidadProducto').disabled = !isChecked;
        });

        document.getElementById('categoriaProducto').addEventListener('change', function () {
            const selectedValue = this.value;
            const descripcionCategoria = document.getElementById('descripcionCategoria');
            const nuevaCategoriaContainer = document.getElementById('nuevaCategoriaContainer');

            if (selectedValue === 'nueva') {
                nuevaCategoriaContainer.style.display = 'block'; 
                descripcionCategoria.readOnly = true; 
                descripcionCategoria.value = ''; 
                descripcionCategoria.style.display = 'none';
            } else {
                nuevaCategoriaContainer.style.display = 'none'; 
                descripcionCategoria.readOnly = true; 
                descripcionCategoria.value = this.options[this.selectedIndex].getAttribute('data-descripcion'); 
                descripcionCategoria.style.display = 'block';
            }
        });
    </script>
</body>
</html>