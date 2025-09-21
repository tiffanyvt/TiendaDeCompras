
    <!-- Formulario para crear una nueva lista de deseos -->
    <form method="POST" action="CrearLista.php" class="border p-4" enctype="multipart/form-data">
        <div class="form-group">
            <input type="text" id="nombre_lista" name="nombre_lista" class="form-control" placeholder="Nombre de la lista" required>
        </div>
        <div class="form-group">
            <textarea id="descripcion_lista" name="descripcion_lista" class="form-control" placeholder="Descripción"></textarea>
        </div>
        <div class="form-group">
            <label for="estadolista">Visibilidad de la lista</label>
            <select id="estadolista" name="estadolista" class="form-control">
                <option value="1">Pública</option>
                <option value="0">Privada</option>
            </select>
        </div>
        <button type="submit" class="btn-crear-wl">Crear</button>
    </form>

    <!-- Mostrar listas existentes -->
    <?php
   include '..//ConexionDB.php';
    $usuario_id = $_SESSION['id']; // Obtén el ID del usuario actual
    $query_listas = "SELECT * FROM listas_deseos WHERE id_usuario = $usuario_id";
    $result_listas = $conn->query($query_listas);

    if ($result_listas->num_rows > 0): ?>
        <ul class="list-group">
            <?php while ($lista = $result_listas->fetch_assoc()): ?>
                <li class="list-group-item d-flex justify-content-between align-items-center">
                    <div>
                        <strong><?php echo htmlspecialchars($lista['nombre_lista']); ?></strong>
                        <p><?php echo htmlspecialchars($lista['descripcion']); ?></p>
                        <!-- Checkbox para cambiar visibilidad -->
                        <div class="form-check form-switch">
                            <input 
                                type="checkbox" 
                                class="form-check-input cambiar-visibilidad" 
                                id="visibilidad<?php echo $lista['id_lista']; ?>" 
                                data-id-lista="<?php echo $lista['id_lista']; ?>" 
                                <?php echo $lista['estadolista'] ? 'checked' : ''; ?>
                            >
                            <label class="form-check-label" for="visibilidad<?php echo $lista['id_lista']; ?>">
                                <?php echo $lista['estadolista'] ? 'Pública' : 'Privada'; ?>
                            </label>
                        </div>
                    </div>
                    <div>
<!-- Botón para redirigir a la página de productos de la lista -->

<a href="VerLista.php?id_lista=<?php echo $lista['id_lista']; ?>" class="btn btn-sm btn-lila">
  Ver productos
</a>

                        <form action="EliminarLista.php" method="POST" class="d-inline">
                            <input type="hidden" name="id_lista" value="<?php echo $lista['id_lista']; ?>">
                            <button type="submit" class="btn btn-danger btn-sm">Eliminar</button>
                        </form>
                    </div>
                </li>

                <!-- Ventana modal para mostrar productos -->
                <div class="modal fade" id="modalLista<?php echo $lista['id_lista']; ?>" tabindex="-1" aria-labelledby="modalLabel<?php echo $lista['id_lista']; ?>" aria-hidden="true">
                    <div class="modal-dialog modal-lg">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="modalLabel<?php echo $lista['id_lista']; ?>">Productos en "<?php echo htmlspecialchars($lista['nombre_lista']); ?>"</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                <?php
                                $id_lista = $lista['id_lista'];
                                $query_productos = "
                                    SELECT p.nombre, p.descripcion, p.precio
                                    FROM productos p
                                    INNER JOIN listas_deseos_productos ldp ON p.id_producto = ldp.id_producto
                                    WHERE ldp.id_lista = $id_lista
                                ";
                                $result_productos = $conn->query($query_productos);

                                if ($result_productos->num_rows > 0): ?>
                                    <ul class="list-group">
                                        <?php while ($producto = $result_productos->fetch_assoc()): ?>
                                            <li class="list-group-item">
                                                <strong><?php echo htmlspecialchars($producto['nombre']); ?></strong>
                                                <p><?php echo htmlspecialchars($producto['descripcion']); ?></p>
                                                <span class="text-muted">Precio: $<?php echo htmlspecialchars($producto['precio']); ?></span>
                                            </li>
                                        <?php endwhile; ?>
                                    </ul>
                                <?php else: ?>
                                    <p>No hay productos en esta lista.</p>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
        </ul>
    <?php else: ?>
        <p style="margin-top: 5px; text-align:center;">No tienes listas de deseos.</p>
    <?php endif; ?>

<script>
    // Función para cambiar la visibilidad de una lista
    document.querySelectorAll('.cambiar-visibilidad').forEach(function(checkbox) {
        checkbox.addEventListener('change', function() {
            const idLista = this.getAttribute('data-id-lista');
            const esPublica = this.checked ? 1 : 0;

            // Enviar solicitud AJAX para actualizar visibilidad
            fetch('CambiarVisibilidad.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({ id_lista: idLista, estadolista: esPublica })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    const label = document.querySelector(`label[for="visibilidad${idLista}"]`);
                    label.textContent = esPublica ? 'Pública' : 'Privada';
                } else {
                    alert('Error al cambiar la visibilidad');
                    this.checked = !esPublica; // Revertir cambio en caso de error
                }
            });
        });
    });
</script>
