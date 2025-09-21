<?php
session_start();
require '../ConexionDB.php';

// 1. Verificación de sesión y rol más robusta
if (!isset($_SESSION['id'])) {
    header('Location: ../Login/Login.php?redir=lista_chats');
    exit();
}

// 2. Obtener el rol del usuario actual desde la base de datos
$sql_rol = "SELECT rol_id FROM usuarios WHERE id = ?";
$stmt_rol = $conn->prepare($sql_rol);

if ($stmt_rol === false) {
    die("Error en la verificación de permisos: " . $conn->error);
}

$stmt_rol->bind_param("i", $_SESSION['id']);
$stmt_rol->execute();
$result_rol = $stmt_rol->get_result();

if ($result_rol->num_rows === 0) {
    die("Usuario no encontrado en el sistema.");
}

$usuario = $result_rol->fetch_assoc();

// 3. Verificar que sea vendedor (rol_id = 3)
if ($usuario['rol_id'] != 3) {
    die("Acceso restringido: Esta función es solo para vendedores.");
}

$vendedor_id = $_SESSION['id'];

// 4. Consulta optimizada para obtener los chats
$sql = "
    SELECT 
        p.id_producto, 
        p.nombre AS nombre_producto,
        u.id AS cliente_id,
        u.nombre_usuario AS nombre_cliente,
        u.avatar,
        MAX(c.fecha_hora) AS ultima_actividad,
        (SELECT m.mensaje FROM chat m
         WHERE m.producto_id = p.id_producto
         AND ((m.remitente_id = u.id AND m.destinatario_id = p.vendedor)
              OR (m.remitente_id = p.vendedor AND m.destinatario_id = u.id))
         ORDER BY m.fecha_hora DESC LIMIT 1) AS ultimo_mensaje
    FROM productos p
    JOIN chat c ON c.producto_id = p.id_producto
    JOIN usuarios u ON (c.remitente_id = u.id OR c.destinatario_id = u.id) AND u.id != p.vendedor
    WHERE p.vendedor = ?
      AND p.borrar = 0
      AND p.tipo_venta = 'cotizacion'
    GROUP BY p.id_producto, u.id
    ORDER BY ultima_actividad DESC
";

$stmt = $conn->prepare($sql);
if ($stmt === false) {
    die("Error al preparar la consulta: " . $conn->error);
}

$stmt->bind_param("i", $vendedor_id);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chats</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
     <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="Lista.css">
      <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</head>
<body>
<button type="button" class="btn btn-secondary mb-3" onclick="history.back()">← Volver</button>

    <div class="container py-4">
        <h2 class="mb-4">CHATS CON CLIENTES PARA COTIZACIÓN</h2>
        
        <?php if ($result->num_rows > 0): ?>
            <div class="list-group">
                <?php while ($chat = $result->fetch_assoc()): 
                    // Procesar el avatar (BLOB a imagen)
                    $avatar_img = !empty($chat['avatar']) ? 
                        'data:image/jpeg;base64,'.base64_encode($chat['avatar']) : 
                        '../assets/img/default-profile.jpg';
                ?>
                    <a href="ChatVendedor.php?producto=<?= $chat['id_producto'] ?>&cliente=<?= $chat['cliente_id'] ?>" 
                       class="list-group-item list-group-item-action chat-item py-3">
                        <div class="d-flex align-items-center">
                            <img src="<?= $avatar_img ?>" class="avatar-cliente" alt="Cliente">
                            <div class="flex-grow-1">
                                <div class="d-flex justify-content-between align-items-center">
                                    <h5 class="mb-1">Cliente: <?= htmlspecialchars($chat['nombre_cliente']) ?></h5>
                                </div>
                                <p class="mb-1"><strong>Producto:</strong><em> <?= htmlspecialchars($chat['nombre_producto']) ?> </em></p>
                                <p class="mb-0 text-muted">Último mensaje: <?= htmlspecialchars($chat['ultimo_mensaje'] ?? 'Nuevo chat') ?></p>
                            </div>
                        </div>
                    </a>
                <?php endwhile; ?>
            </div>
        <?php else: ?>
            <div class="alert alert-info">
                <i class="bi bi-info-circle"></i> Aún no tienes chats con clientes.
            </div>
        <?php endif; ?>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

<?php
function tiempoTranscurrido($fecha) {
    $fecha = new DateTime($fecha);
    $ahora = new DateTime();
    $diferencia = $ahora->diff($fecha);

    if ($diferencia->y > 0) return "Hace " . $diferencia->y . " año" . ($diferencia->y > 1 ? 's' : '');
    if ($diferencia->m > 0) return "Hace " . $diferencia->m . " mes" . ($diferencia->m > 1 ? 'es' : '');
    if ($diferencia->d > 0) return "Hace " . $diferencia->d . " día" . ($diferencia->d > 1 ? 's' : '');
    if ($diferencia->h > 0) return "Hace " . $diferencia->h . " hora" . ($diferencia->h > 1 ? 's' : '');
    if ($diferencia->i > 0) return "Hace " . $diferencia->i . " minuto" . ($diferencia->i > 1 ? 's' : '');
    return "Hace unos segundos";
}
?>