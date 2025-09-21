<form method="POST" action="CrearProducto.php" class="border p-4" enctype="multipart/form-data">

        <div class="form-group">
            <input type="text" class="form-control" id="nombreProducto" name="nombreProducto" placeholder="Nombre del producto" required>
        </div>

        <div class="form-group">
            <textarea class="form-control" id="descripcionProducto" name="descripcionProducto" rows="4" placeholder="Descripción del producto" required></textarea>
        </div>

        <div class="form-group">
            <label for="imagenesProducto">Imágenes del producto (mínimo: 3):</label>
            <input type="file" class="form-control-file" id="imagenesProducto" name="imagenesProducto[]" accept="image/*" multiple required>
        </div>

        <div class="form-group">
            <label for="videoProducto">Video del producto (mínimo: 1):</label>
            <input type="file" class="form-control-file" id="videoProducto" name="videoProducto" accept="video/*" required>
        </div>

         <div class="form-group form-check">
            <label class="form-check-label" for="tipoVenta">Es un producto tipo venta</label>
            <input type="checkbox" class="form-check-input" id="tipoVenta" name="tipoVenta" title="Producto tipo venta" value="venta">
        </div>

        <div class="form-group">
            <input type="number" class="form-control" id="precioProducto" name="precioProducto" step="0.01" min="0" placeholder="Precio del producto" disabled>
        </div>

        <div class="form-group">
            <input type="number" class="form-control" id="cantidadProducto" name="cantidadProducto" min="0" placeholder="Cantidad disponible del producto" disabled>
        </div>

        <div class="form-group">
            <select class="form-control" id="categoriaProducto" name="categoriaProducto" required>
                <option value="" disabled selected>Categoría del producto:</option>
                    
                    <!-- Opciones que hay en la BD -->
                
                <?php 

                $categorias = $conn->query("SELECT nombre, descripcion FROM categorias");
                while ($categoria = $categorias->fetch_assoc()) {
                    echo "<option value='{$categoria['nombre']}' data-descripcion='{$categoria['descripcion']}'>{$categoria['nombre']}</option>";
                }
                ?>

                <option value="nueva">Crear una nueva categoría</option>
            </select>
        </div>

            <!--En caso de ser una nueva categoría -->
        <div id="nuevaCategoriaContainer" style="display: none;">
            <div class="form-group">
                <input type="text" class="form-control" id="nombreNuevaCategoria" name="nombreNuevaCategoria" placeholder="Nombre de la Categoría" required>
            </div>
            <div class="form-group">
                <textarea class="form-control" id="descripcionNuevaCategoria" name="descripcionNuevaCategoria" rows="3" placeholder="Descripción de la Categoría"></textarea>
            </div>
        </div>

            <!--Si es una categoría ya existente mostrar la descripción que ya tiene -->
        <div class="form-group">
            <textarea class="form-control" id="descripcionCategoria" name="descripcionCategoria" rows="3" readonly placeholder="Descripción de la categoría" style="display: none;"></textarea>
        </div>

        <button type="submit" class="btn-crear-producto">Publicar producto</button>
</form>

<script>
    document.getElementById('categoriaProducto').addEventListener('change', function () {
    const selectedValue = this.value;
    const descripcionCategoria = document.getElementById('descripcionCategoria');
    const nuevaCategoriaContainer = document.getElementById('nuevaCategoriaContainer');

    const nombreNueva = document.getElementById('nombreNuevaCategoria');
    const descripcionNueva = document.getElementById('descripcionNuevaCategoria');

    if (selectedValue === 'nueva') {
        nuevaCategoriaContainer.style.display = 'block';
        descripcionCategoria.style.display = 'none';

        nombreNueva.required = true;
        descripcionNueva.required = true;
    } else {
        nuevaCategoriaContainer.style.display = 'none';
        descripcionCategoria.style.display = 'block';

        nombreNueva.required = false;
        descripcionNueva.required = false;
    }
});

</script>