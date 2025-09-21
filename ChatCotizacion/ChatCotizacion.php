<?php
session_start();
require '../ConexionDB.php';

if (!isset($_SESSION['id'])) {
    die("Inicia sesión para acceder al chat.");
}

$id = $_SESSION['id'];
$producto_id = $_GET['producto'] ?? null;

if (!$producto_id) {
    die("Producto no especificado.");
}

// Obtener información del producto y vendedor
$sql = "SELECT p.nombre, p.vendedor, u.nombre_usuario AS vendedor_nombre 
        FROM productos p 
        JOIN usuarios u ON p.vendedor = u.id 
        WHERE p.id_producto = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $producto_id);
$stmt->execute();
$result = $stmt->get_result();
$producto = $result->fetch_assoc();

if (!$producto) {
    die("Producto no encontrado.");
}

$vendedor_id = $producto['vendedor'];
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chat de cotización</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
     <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="ChatCliente.css">
</head>
<body>
    <button type="button" class="btn btn-secondary mb-3" onclick="history.back()">← Volver</button>
    <div class="chat-container">
       <div class="chat-header">
            <h4>Cotización del producto: <em><?= htmlspecialchars($producto['nombre']) ?></em></h4>
            <p class="mb-0">Vendedor: <?= htmlspecialchars($producto['vendedor_nombre']) ?></p>
        </div>

       <?php
            // Mostrar cotizaciones pendientes para este cliente y este producto
            $sql = "SELECT c.*, p.nombre AS nombre_producto 
                    FROM cotizaciones c 
                    JOIN productos p ON c.id_producto = p.id_producto 
                    WHERE c.id_cliente = ? AND c.estado = 'pendiente' AND c.id_producto = ?";
            $stmt = $conn->prepare($sql);
            if (!$stmt) {
                die("Error en la preparación de la consulta: " . $conn->error);
            }
            $stmt->bind_param("ii", $id, $producto_id);
            $stmt->execute();
            $resultado = $stmt->get_result();

            while ($row = $resultado->fetch_assoc()) {
                echo "<div class='alert alert-info mt-3'>";
                echo "<strong>OFERTA RECIBIDA:</strong><br>";
                echo "Producto: " . htmlspecialchars($row['nombre_producto']) . "<br>";
                echo "Precio acordado: <strong>$" . number_format($row['precio_cotizado'], 2) . "</strong><br>";
                echo "Cantidad: " . $row['cantidad'] . "<br><br>";
                echo "<form action='../ChatCotizacion/AceptarCotizacion.php' method='POST'>";
                echo "<input type='hidden' name='id_cotizacion' value='" . $row['id'] . "'>";
                echo "<button type='submit' class='btn btn-success btn-sm' id='aceptar'>Aceptar cotización</button>";
                echo "</form></div>";
            }
            ?>

        <div id="chat-box" class="chat-box"></div>
        
        <div class="chat-input">
            <input type="text" id="mensaje" placeholder="Escribe tu mensaje..." autocomplete="off">
            <button onclick="enviarMensaje()">Enviar</button>
        </div>
    </div>

    <script>
        let ultimoId = 0;
        const usuarioId = <?= $id ?>;
        const vendedorId = <?= $vendedor_id ?>;
        const productoId = <?= $producto_id ?>;
        const esVendedor = <?= ($id == $vendedor_id) ? 'true' : 'false' ?>;

        function obtenerMensajes() {
            let url = `ObtenerMensajes.php?producto_id=${productoId}&ultimo_id=${ultimoId}`;
            
            // Si es vendedor, necesita el parámetro cliente_id
            if (esVendedor) {
                const clienteId = new URLSearchParams(window.location.search).get('cliente');
                if (clienteId) {
                    url += `&cliente_id=${clienteId}`;
                }
            }

            fetch(url)
                .then(response => {
                    if (!response.ok) throw new Error('Error al cargar mensajes');
                    return response.json();
                })
                .then(mensajes => {
                    const chatBox = document.getElementById('chat-box');
                    mensajes.forEach(mensaje => {
                        if (!document.getElementById(`msg-${mensaje.id}`)) {
                            const esUsuario = mensaje.remitente_id == usuarioId;
                            const clase = esUsuario ? 'sent' : 'received';
                            const remitente = esUsuario ? 'Tú' : (esVendedor ? 'Cliente' : ' <?= htmlspecialchars($producto['vendedor_nombre']) ?>');
                            //const remitente = esUsuario ? 'Tú' : (esVendedor ? 'Cliente' : 'Vendedor');
                            
                            const msgDiv = document.createElement('div');
                            msgDiv.id = `msg-${mensaje.id}`;
                            msgDiv.className = `message ${clase}`;
                            msgDiv.innerHTML = `
                                <strong>${remitente}:</strong>
                                <p>${mensaje.mensaje}</p>
                                <span class="message-time">${new Date(mensaje.fecha_hora).toLocaleString()}</span>
                            `;
                            
                            chatBox.appendChild(msgDiv);
                            ultimoId = mensaje.id;
                        }
                    });
                    chatBox.scrollTop = chatBox.scrollHeight;
                })
                .catch(error => console.error('Error:', error));
        }

        function enviarMensaje() {
            const mensajeInput = document.getElementById('mensaje');
            const mensaje = mensajeInput.value.trim();

            if (!mensaje) return;

            fetch('EnviarMensaje.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: `producto_id=${productoId}&remitente_id=${usuarioId}&destinatario_id=${esVendedor ? new URLSearchParams(window.location.search).get('cliente') : vendedorId}&mensaje=${encodeURIComponent(mensaje)}`
            })
            .then(response => {
                if (!response.ok) throw new Error('Error al enviar');
                mensajeInput.value = '';
                obtenerMensajes();
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Error al enviar el mensaje');
            });
        }

        // Cargar mensajes cada 2 segundos y al iniciar
        setInterval(obtenerMensajes, 2000);
        obtenerMensajes();

        // Enviar con Enter
        document.getElementById('mensaje').addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                enviarMensaje();
            }
        });
    </script>
</body>
</html>