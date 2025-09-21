<?php
require '../ConexionDB.php';

if (!isset($_SESSION['nombre_usuario'])) {
    echo "<p>Por favor, inicia sesión para consultar tus pedidos.</p>";
    exit;
}

$id_cliente = $_SESSION['id'];

$fecha_inicio = isset($_POST['fecha_inicio']) ? $_POST['fecha_inicio'] : null;
$fecha_fin = isset($_POST['fecha_fin']) ? $_POST['fecha_fin'] : null;
$categoria = isset($_POST['categoria']) ? $_POST['categoria'] : null;

// Consulta base
$query = "
    SELECT 
        cv.fecha_hora, 
        c.nombre AS categoria, 
        p.id_producto,
        p.nombre AS producto, 
        p.valoracion, 
        cv.precio_total AS precio
    FROM compras_ventas cv
    JOIN productos p ON cv.id_producto = p.id_producto
    JOIN categorias c ON p.categoria = c.nombre
    WHERE cv.id_cliente = ?
";

$conditions = [];
$params = [$id_cliente];
$types = 'i';

if ($fecha_inicio) {
    $conditions[] = "cv.fecha_hora >= ?";
    $params[] = $fecha_inicio;
    $types .= 's';
}

if ($fecha_fin) {
    $conditions[] = "cv.fecha_hora <= ?";
    $params[] = $fecha_fin;
    $types .= 's';
}

if ($categoria) {
    $conditions[] = "c.nombre = ?";
    $params[] = $categoria;
    $types .= 's';
}

if (!empty($conditions)) {
    $query .= " AND " . implode(" AND ", $conditions);
}

$query .= " ORDER BY cv.fecha_hora DESC";

$stmt = $conn->prepare($query);
$stmt->bind_param($types, ...$params);
$stmt->execute();
$result = $stmt->get_result();

// Obtener las categorías para el filtro
$categorias_query = "SELECT DISTINCT nombre FROM categorias";
$categorias_result = $conn->query($categorias_query);
?>
<!-- Filtros -->
<form method="POST" action="">
    <div class="form-row">
        <div class="form-group">
            <label for="fecha_inicio">Fecha inicial:</label>
            <input type="date" id="fecha_inicio" name="fecha_inicio" class="form-control" value="<?php echo htmlspecialchars($fecha_inicio); ?>">
        </div>
        <div class="form-group">
            <label for="fecha_fin">Fecha fin</label>
            <input type="date" id="fecha_fin" name="fecha_fin" class="form-control" value="<?php echo htmlspecialchars($fecha_fin); ?>">
        </div>
        <div class="form-group">
            <label for="categoria">Categoría</label>
            <select id="categoria" name="categoria" class="form-control">
                <option value="">Todas las categorías</option>
                <?php while ($categoria_row = $categorias_result->fetch_assoc()): ?>
                    <option value="<?php echo htmlspecialchars($categoria_row['nombre']); ?>" 
                        <?php echo $categoria === $categoria_row['nombre'] ? 'selected' : ''; ?>>
                        <?php echo htmlspecialchars($categoria_row['nombre']); ?>
                    </option>
                <?php endwhile; ?>
            </select>
        </div>
        <div class="form-group col-md-3 align-self-end">
            <button type="submit" class="btn-filtrar">Filtrar</button>
        </div>
    </div>
</form>

<!-- Tabla de productos -->
<table class="table table-striped">
    <thead>
        <tr id="tr-info">
            <th>Fecha y hora de compra</th>
            <th>Categoría</th>
            <th>Producto</th>
            <th>Valoración</th>
            <th>Precio</th>
            <th> </th>
        </tr>
    </thead>
    <tbody>
        <?php if ($result->num_rows > 0): ?>
            <?php while ($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?php echo htmlspecialchars($row['fecha_hora']); ?></td>
                    <td><?php echo htmlspecialchars($row['categoria']); ?></td>
                    <td><?php echo htmlspecialchars($row['producto']); ?></td>
                    <td><?php echo htmlspecialchars(number_format($row['valoracion'], 1)); ?></td>
                    <td><?php echo htmlspecialchars(number_format($row['precio'], 2, ',', '.')); ?> MXN</td>
                    <td>
                        <!-- Cambia el formulario para que no recargue la página -->
                        <form method="POST" action="CalificarProducto.php" class="form-calificacion">
                            <input type="hidden" name="id_producto" value="<?php echo $row['id_producto']; ?>">
                            <textarea name="comentario" placeholder="Escribe un comentario" required></textarea>
                            <input type="number" name="valoracion" min="1" max="5" step="0.1" placeholder="Valoración del 1 al 5" required>
                            <button type="submit" class="btn-enviar">ENVIAR</button>
                        </form>
                    </td>
                </tr>
            <?php endwhile; ?>
        <?php else: ?>
            <tr>
                <td colspan="6">No se encontraron productos.</td>
            </tr>
        <?php endif; ?>
    </tbody>
</table>