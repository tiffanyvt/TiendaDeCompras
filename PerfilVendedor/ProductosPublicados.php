<?php
require '../ConexionDB.php';

$id_vendedor = $_SESSION['id'];

$filtro_categoria = isset($_GET['categoria']) && $_GET['categoria'] !== '' ? $_GET['categoria'] : null;
?>

<form method="GET" class="mb-4 d-flex align-items-center gap-2">
    <label for="categoria">Filtrar por categoría: </label>
    <select name="categoria" id="categoria" class="form-control w-25 d-inline-block">
        <option value="">Todas las categorías</option>
        <?php
        $categorias = $conn->query("SELECT DISTINCT categoria FROM productos WHERE vendedor = $id_vendedor AND borrar = 0");
        while ($row = $categorias->fetch_assoc()):
            $selected = ($filtro_categoria === $row['categoria']) ? 'selected' : '';
            echo "<option value='{$row['categoria']}' $selected>{$row['categoria']}</option>";
        endwhile;
        ?>
    </select>
    <button type="submit" class="btn-filtrar">Filtrar</button>
</form>

<?php

// Consulta ajustada según el filtro
if ($filtro_categoria) {
    $query = "SELECT id_producto, nombre, categoria, cantidad, tipo_venta, estado 
              FROM productos 
              WHERE vendedor = ? AND categoria = ? AND borrar = 0";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("is", $id_vendedor, $filtro_categoria);
} else {
    $query = "SELECT id_producto, nombre, categoria, cantidad, tipo_venta, estado 
              FROM productos 
              WHERE vendedor = ? AND borrar = 0";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $id_vendedor);
}

$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0): ?>
    <ul class="list-group mt-4">
        <?php while ($producto = $result->fetch_assoc()): ?>
            <li class="list-group-item d-flex justify-content-between">
                <div>
                    <h4><?php echo htmlspecialchars($producto['nombre']); ?></h4>
                    <p><b>Disponible:</b> <?php echo htmlspecialchars($producto['cantidad']); ?></p>
                    <p><b>Categoría:</b> <?php echo htmlspecialchars($producto['categoria']); ?></p>
                    <p><b>Tipo de venta:</b> <?php echo htmlspecialchars($producto['tipo_venta']); ?></p>
                    <p><b>Estado del producto:</b> <?php echo ucfirst(htmlspecialchars($producto['estado'])); ?></p>
                </div>

                <div>
                    <a href="EditarProducto.php?id=<?php echo $producto['id_producto']; ?>" class="btn-editar-p">Editar</a>

                    <form method="POST" action="EliminarProducto.php" class="d-inline">
                        <input type="hidden" name="id_producto" value="<?php echo $producto['id_producto']; ?>">
                        <button type="submit" class="btn-eliminar-p">Eliminar</button>
                    </form>
                </div>
            </li>
        <?php endwhile; ?>
    </ul>
<?php else: ?>
    <p class="mt-4">No hay productos publicados<?php echo $filtro_categoria ? " en la categoría '$filtro_categoria'" : ""; ?>.</p>
<?php endif; ?>