<?php
session_start();
require '../ConexionDB.php';

// Verificación robusta de sesión y rol
if (!isset($_SESSION['id'])) {
    header('HTTP/1.1 403 Forbidden');
    die(json_encode(['error' => 'Debes iniciar sesión para acceder a esta página.']));
}

// Obtener rol desde la base de datos para mayor seguridad
$sql_rol = "SELECT rol_id FROM usuarios WHERE id = ?";
$stmt_rol = $conn->prepare($sql_rol);
$stmt_rol->bind_param("i", $_SESSION['id']);
$stmt_rol->execute();
$result_rol = $stmt_rol->get_result();

if ($result_rol->num_rows === 0) {
    header('HTTP/1.1 403 Forbidden');
    die(json_encode(['error' => 'Usuario no encontrado.']));
}

$usuario = $result_rol->fetch_assoc();

// Verificar que sea vendedor (rol_id = 3)
if ($usuario['rol_id'] != 3) {
    header('HTTP/1.1 403 Forbidden');
    die(json_encode(['error' => 'Acceso restringido a vendedores.']));
}

$vendedor_id = $_SESSION['id'];
$producto_id = $_GET['producto'] ?? null;
$cliente_id = $_GET['cliente'] ?? null;

// Validar parámetros
if (!$producto_id || !$cliente_id) {
    header('HTTP/1.1 400 Bad Request');
    die(json_encode(['error' => 'Parámetros incompletos.']));
}

// Verificar que el producto pertenece al vendedor
$sql_verificar = "SELECT p.nombre AS producto_nombre, 
                         u.nombre_usuario AS cliente_nombre,
                         u.avatar AS cliente_avatar
                  FROM productos p
                  JOIN usuarios u ON u.id = ?
                  WHERE p.id_producto = ? AND p.vendedor = ?";
$stmt_verificar = $conn->prepare($sql_verificar);
$stmt_verificar->bind_param("iii", $cliente_id, $producto_id, $vendedor_id);
$stmt_verificar->execute();
$result_verificar = $stmt_verificar->get_result();

if ($result_verificar->num_rows === 0) {
    header('HTTP/1.1 404 Not Found');
    die(json_encode(['error' => 'Chat no encontrado o no autorizado.']));
}

$datos_chat = $result_verificar->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chat con cliente <?= htmlspecialchars($datos_chat['cliente_nombre']) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="ChatVendedor.css">
</head>
<body>
      <button type="button" class="btn btn-secondary mb-3" onclick="history.back()">← Volver</button>
    <div class="container py-4" id="c-bord">
        <div class="d-flex align-items-center mb-4" id="header-arriba">
            <?php 
                $avatar_cliente = !empty($datos_chat['cliente_avatar']) ? 
                    'data:image/jpeg;base64,'.base64_encode($datos_chat['cliente_avatar']) : 
                    '../assets/img/default-profile.jpg';
            ?>
            <img src="<?= $avatar_cliente ?>" class="avatar-chat me-3" alt="Cliente">
            <div>
                <h4>Cotización del producto:  <em> <?= htmlspecialchars($datos_chat['producto_nombre']) ?> </em></h4>
                <p class="mb-0">Chat con cliente: <?= htmlspecialchars($datos_chat['cliente_nombre']) ?></p>
            
            </div>
        </div>

        <div id="chat-container" class="chat-container">
            <!-- Mensajes se cargarán aquí via JavaScript -->
        </div>

        <div class="input-group mb-3">
            <input type="text" id="mensaje" class="form-control" placeholder="Escribe tu mensaje..." autocomplete="off">
            <button onclick="enviarMensaje()">
                Enviar
            </button>
            <!-- Agrega esto dentro del cuerpo del chat, justo debajo del input para enviar mensajes -->
        </div>
        <form action="../ChatCotizacion/EnviarCotizacion.php" method="POST" style="margin-top: 10px; margin-left: 10px;">
                <input type="hidden" name="id_producto" value="<?php echo $_GET['producto']; ?>">
                <input type="hidden" name="id_cliente" value="<?php echo $_GET['cliente']; ?>">
                <label>Precio: </label><input type="number" name="precio" step="0.01" required>
                <label>Cantidad: </label><input type="number" name="cantidad" min="1" required>
                <button type="submit">Enviar cotización</button>
        </form>
    </div>

    <script>
           // Configuración inicial
    const vendedorId = <?= $vendedor_id ?>;
    const clienteId = <?= $cliente_id ?>;
    const productoId = <?= $producto_id ?>;
    let ultimoId = 0;
    let cargandoMensajes = false; // Bandera para evitar solapamientos

    // Función para cargar mensajes
    function cargarMensajes() {
        if (cargandoMensajes) return; // Evitar múltiples llamadas simultáneas
        
        cargandoMensajes = true;
        
        fetch(`ObtenerMensajesVendedor.php?producto_id=${productoId}&vendedor_id=${vendedorId}&cliente_id=${clienteId}&ultimo_id=${ultimoId}&_=${new Date().getTime()}`)
            .then(response => {
                if (!response.ok) throw new Error('Error en la respuesta');
                return response.json();
            })
            .then(mensajes => {
                const chatContainer = document.getElementById('chat-container');
                
                // Limpiar solo si es la primera carga
                if (ultimoId === 0) {
                    chatContainer.innerHTML = '';
                }
                
                mensajes.forEach(msg => {
                    // Verificar si el mensaje ya existe
                    if (!document.getElementById(`msg-${msg.id}`)) {
                        const esVendedor = msg.remitente_id == vendedorId;
                        const divMensaje = document.createElement('div');
                        divMensaje.id = `msg-${msg.id}`;
                        divMensaje.className = esVendedor ? 'message-vendedor' : 'message-cliente';
                        divMensaje.innerHTML = `
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <strong>${esVendedor ? 'Tú:' : ' <?= htmlspecialchars($datos_chat['cliente_nombre']) ?>:'}</strong>
                            </div>
                            <p class="mb-0">${msg.mensaje}</p>
                            <span class="message-time">${new Date(msg.fecha_hora).toLocaleString()}</span>
                        `;
                        chatContainer.appendChild(divMensaje);
                        ultimoId = msg.id;
                    }
                });
                
                chatContainer.scrollTop = chatContainer.scrollHeight;
                cargandoMensajes = false;
            })
            .catch(error => {
                console.error('Error:', error);
                cargandoMensajes = false;
            });
    }

        // Función para enviar mensaje
        function enviarMensaje() {
            const inputMensaje = document.getElementById('mensaje');
            const mensaje = inputMensaje.value.trim();
            
            if (!mensaje) return;

            fetch('EnviarMensajeVendedor.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: `producto_id=${productoId}&remitente_id=${vendedorId}&destinatario_id=${clienteId}&mensaje=${encodeURIComponent(mensaje)}`
            })
            .then(response => {
                if (!response.ok) throw new Error('Error al enviar');
                inputMensaje.value = '';
                cargarMensajes();
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Error al enviar el mensaje');
            });
        }

        // Función para formatear fecha
        function formatFecha(fechaStr) {
            const fecha = new Date(fechaStr);
            return fecha.toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' });
        }

        // Cargar mensajes cada 2 segundos y al iniciar
        setInterval(cargarMensajes, 2000);
        document.addEventListener('DOMContentLoaded', cargarMensajes);

        // Enviar mensaje al presionar Enter
        document.getElementById('mensaje').addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                enviarMensaje();
            }
        });
    </script>
</body>
</html>