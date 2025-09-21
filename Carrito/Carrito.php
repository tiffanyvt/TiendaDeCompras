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
$imagen_usuario = null;

$query = "SELECT avatar, rol_id FROM usuarios WHERE nombre_usuario = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("s", $nombre_usuario);
$stmt->execute();
$stmt->bind_result($imagen_usuario, $rol_usuario);
$stmt->fetch();
$stmt->close();

$imagen_base64 = $imagen_usuario ? "data:image/png;base64," . base64_encode($imagen_usuario) : "default_profile.png"; // Imagen predeterminada si no hay avatar

$query_rol_actual = "SELECT rol_id FROM usuarios WHERE id = ?";
$stmt_rol = $conn->prepare($query_rol_actual);
$stmt_rol->bind_param("i", $_SESSION['id']);
$stmt_rol->execute();
$stmt_rol->bind_result($rol_usuario_actual);
$stmt_rol->fetch();
$stmt_rol->close();

$perfil_url = "#"; 
switch ($rol_usuario_actual) {
    case 4: 
        $perfil_url = "../PerfilCliente/PerfilCliente.php";
        break;
    default:
        $perfil_url = "../PerfilCliente/PerfilCliente.php";
        break;
}

$nombre_usuario = $_SESSION['nombre_usuario'];
$query_usuario = "SELECT id FROM usuarios WHERE nombre_usuario = ?";
$stmt = $conn->prepare($query_usuario);
$stmt->bind_param("s", $nombre_usuario);
$stmt->execute();
$stmt->bind_result($id_usuario);
$stmt->fetch();
$stmt->close();

$query_carrito = "SELECT c.id_carrito, c.id_producto, c.cantidad, c.precio_acordado,
                         p.nombre, p.precio, p.tipo_venta, p.cantidad AS stock 
                  FROM carrito_compras c
                  JOIN productos p ON c.id_producto = p.id_producto
                  WHERE c.id_usuario = ?";
$stmt = $conn->prepare($query_carrito);
$stmt->bind_param("i", $id_usuario);
$stmt->execute();
$result_carrito = $stmt->get_result();

$total_compra = 0; 
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Carrito de compras de Link 2 Shop</title>
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
     <!--..............NAVBAR............-->
<nav class="navbar navbar-expand-lg">
    <a class="navbar-brand" href="../PaginaInicio/PaginaInicio.php">
        <img src="../link2shop.png" alt="Logo">
    </a>

    <div class="collapse navbar-collapse" id="navbarNav">
        
    <h1 class="text-center">Carrito de compras</h1>

    <!-- PERFIL Y CERRAR SESION A LA DERECHA -->
        <ul class="navbar-nav">
            <?php if ($rol_usuario == 4): ?>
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

    <div class="row">
         <div class="col-lg-8 mb-4">
    <h2>Carrito de compras</h2>
    <hr>
    <table class="table table-bordered mt-4" style="border: 2px solid #4c0a7f;">
    <thead>
    <tr id="tr-info">
        <th style="background-color: #4c0a7f; color: white;">PRODUCTO</th>
        <th style="background-color: #4c0a7f; color: white;">PRECIO UNITARIO</th>
        <th style="background-color: #4c0a7f; color: white;">CANTIDAD</th>
        <th style="background-color: #4c0a7f; color: white;">PRECIO TOTAL</th>
        <th style="background-color: #4c0a7f; color: white;"></th>
    </tr>
    </thead>
    <tbody>
    <?php if ($result_carrito->num_rows > 0): ?>
        <?php while ($item = $result_carrito->fetch_assoc()): ?>
            <?php 
            $precio_unitario = $item['precio_acordado'] !== null ? $item['precio_acordado'] : $item['precio'];
            $precio_total = $item['cantidad'] * $precio_unitario;
            $total_compra += $precio_total;
            ?>
            <tr id="producto-<?php echo $item['id_producto']; ?>" style="border-bottom: 1px solid #e0b3ff;">
                <td><?php echo htmlspecialchars($item['nombre']); ?></td>
                <td>$<?php echo number_format($precio_unitario, 2); ?></td>
                <td>
                    <?php if ($item['tipo_venta'] === 'cotizacion'): ?>
                        <input type="number" class="form-control" 
                            value="<?php echo $item['cantidad']; ?>" 
                            readonly style="background-color: #f8f9fa; border: none;">
                    <?php else: ?>
                        <input type="number" class="form-control cantidad-input" 
                            value="<?php echo $item['cantidad']; ?>" 
                            min="1" max="<?php echo $item['stock']; ?>" 
                            data-id-carrito="<?php echo $item['id_carrito']; ?>" 
                            data-stock="<?php echo $item['stock']; ?>"
                            style="border: 1px solid #4c0a7f;">
                    <?php endif; ?>
                </td>
                <td>$<span class="precio-total"><?php echo number_format($precio_total, 2); ?></span></td>
                <td>
                    <div style="display: flex; gap: 8px;">
                        <a href="../DetallesProducto/DetallesProducto.php?id=<?php echo $item['id_producto']; ?>" 
                        class="btn btn-sm btn-ver-producto" 
                        style="background-color: #e0b3ff; color: white; border: none; padding: 5px 10px; border-radius: 4px; text-decoration: none;">
                        Ver Producto
                        </a>
                        <form action="EliminarProducto.php" method="POST" style="display: inline;">
                            <input type="hidden" name="id_carrito" value="<?php echo $item['id_carrito']; ?>">
                            <button type="submit" class="btn btn-sm btn-eliminar-carrito">Eliminar</button>
                        </form>
                    </div>
                </td>
            </tr>
        <?php endwhile; ?>
    <?php else: ?>
        <tr>
            <td colspan="5" class="text-center" style="padding: 20px; color: #4c0a7f;">Tu carrito de Link 2 Shop está vacío.</td>
        </tr>
    <?php endif; ?>
    </tbody>
</table>
</div>

<div class="col-lg-4">
<div class="total-compra-container">
    <h3 class="total-compra-text">
        Total a pagar: $<span id="total-compra"><?php echo number_format($total_compra, 2); ?></span>
    </h3>
</div>
<br>

<!-- Contenedor del botón de PayPal -->
<div id="paypal-button-container" class="mt-4"></div>
        </div>
    </div>
</div>
<!-- Incluir el SDK de PayPal -->
<script src="https://www.paypal.com/sdk/js?client-id=AU86QOC2IDSRC_EeUZyBTuceW4CnN_O6J2QWNCoP28I4QUD5Uy2GYo2VolBwruC6n3uiKEhMnxsK0KKi&currency=MXN"></script>
<script>
   paypal.Buttons({ //AU86QOC2IDSRC_EeUZyBTuceW4CnN_O6J2QWNCoP28I4QUD5Uy2GYo2VolBwruC6n3uiKEhMnxsK0KKi
    createOrder: function(data, actions) {
        return actions.order.create({
            purchase_units: [{
                amount: {
                    value: '<?php echo number_format($total_compra, 2, ".", ""); ?>' // Formato correcto
                }
            }]
        });
    },
    onApprove: function(data, actions) {
        return actions.order.capture().then(function(details) {
            fetch('FinalizarCompra.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({
                    orderID: data.orderID,
                    total_compra: '<?php echo number_format($total_compra, 2, ".", ""); ?>'
                })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert('La compra fue finalizada con éxito.');
                    window.location.href = 'Carrito.php';
                } else {
                    alert('Error al finalizar la compra: ' + data.message);
                }
            })
            .catch(error => {
                alert('Error al procesar la compra.');
                console.error(error);
            });
        });
    },
    onError: function(err) {
        alert('Error con PayPal: ' + JSON.stringify(err));
    }

    
}).render('#paypal-button-container');

</script>

<script>
    // Actualizar cantidad dinámicamente
    $(document).on('change', '.cantidad-input', function () {
        const idCarrito = $(this).data('id-carrito');
        const nuevaCantidad = $(this).val();
        const stock = $(this).data('stock');
        const $fila = $(this).closest('tr');
        const $precioTotal = $fila.find('.precio-total');

        if (nuevaCantidad > stock) {
            alert("La cantidad no puede superar el stock disponible.");
            $(this).val(stock);
            return;
        }

        $.ajax({
    url: 'ActualizarCantidad.php',
    type: 'POST',
    data: {
        id_carrito: idCarrito,
        cantidad: nuevaCantidad
    },
    success: function (response) {
        console.log(response); // Verifica la respuesta en la consola
        if (response.success) {
            
            location.reload(); // Esto recarga toda la página

        } else {
            alert(response.message || "Error al actualizar la cantidad.");
        }
    },
    error: function (xhr, status, error) {
        console.error("Error en la petición AJAX:", error);
    }
});

    });
    
</script>

</body>
</html>
