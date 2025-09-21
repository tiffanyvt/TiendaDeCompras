<?php
require '../ConexionDB.php';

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


$id_vendedor = $_SESSION['id'];

$fecha_inicio = isset($_POST['fecha_inicio']) ? $_POST['fecha_inicio'] : null;
$fecha_fin = isset($_POST['fecha_fin']) ? $_POST['fecha_fin'] : null;
$categoria = isset($_POST['categoria']) ? $_POST['categoria'] : null;

$query_detallado = "
    SELECT 
        cv.fecha_hora,
        c.nombre AS categoria,
        p.nombre AS producto,
        p.valoracion,
        p.precio AS precio_unitario,
        p.cantidad AS existencia_actual
    FROM compras_ventas cv
    JOIN productos p ON cv.id_producto = p.id_producto
    JOIN categorias c ON p.categoria = c.nombre
    WHERE cv.id_vendedor = ?
";

$query_agrupado = "
    SELECT 
        DATE_FORMAT(cv.fecha_hora, '%Y-%m') AS mes_anio,
        c.nombre AS categoria,
        COUNT(cv.id_transaccion) AS total_ventas
    FROM compras_ventas cv
    JOIN productos p ON cv.id_producto = p.id_producto
    JOIN categorias c ON p.categoria = c.nombre
    WHERE cv.id_vendedor = ?
";

$conditions = [];
$params = [$id_vendedor];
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
    $query_detallado .= " AND " . implode(" AND ", $conditions);
    $query_agrupado .= " AND " . implode(" AND ", $conditions);
}

$query_detallado .= " ORDER BY cv.fecha_hora DESC";
$query_agrupado .= " GROUP BY mes_anio, categoria ORDER BY mes_anio DESC";

$stmt_detallado = $conn->prepare($query_detallado);
$stmt_detallado->bind_param($types, ...$params);
$stmt_detallado->execute();
$result_detallado = $stmt_detallado->get_result();

$stmt_agrupado = $conn->prepare($query_agrupado);
$stmt_agrupado->bind_param($types, ...$params);
$stmt_agrupado->execute();
$result_agrupado = $stmt_agrupado->get_result();

$categorias_query = "SELECT DISTINCT nombre FROM categorias";
$categorias_result = $conn->query($categorias_query);
?>

<form method="POST" action="">
    <div class="form-row">
        <div class="form-group">
        <label for="fecha_inicio">Fecha inicial:</label>
        <input type="date" id="fecha_inicio" name="fecha_inicio" class="form-control" value="<?php echo htmlspecialchars($fecha_inicio); ?>">
        </div>
        <div class="form-group">
            <label for="fecha_fin">Fecha fin:</label>
            <input type="date" id="fecha_fin" name="fecha_fin" class="form-control" value="<?php echo htmlspecialchars($fecha_fin); ?>">
        </div>
        <div class="form-group">
         <label for="categoria">Categoría del producto:</label>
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


<?php if ($_SERVER['REQUEST_METHOD'] === 'POST'): ?>
    <h3>CONSULTA DETALLADA</h3>
    <table class="table table-striped">
        <thead>
            <tr id="tr-info">
                <th>Fecha y hora de la venta</th>
                <th>Categoría</th>
                <th>Producto</th>
                <th>Calificación</th>
                <th>Precio</th>
                <th>Existencia actual</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($result_detallado->num_rows > 0): ?>
                <?php while ($row = $result_detallado->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($row['fecha_hora']); ?></td>
                        <td><?php echo htmlspecialchars($row['categoria']); ?></td>
                        <td><?php echo htmlspecialchars($row['producto']); ?></td>
                        <td><?php echo htmlspecialchars(number_format($row['valoracion'], 1)); ?></td>
                        <td> <?php 
                        if ($row['precio_unitario'] == 0) {
                            echo "Cotización";
                        } else {
                            echo htmlspecialchars(number_format($row['precio_unitario'], 2)) . " MXN";
                        }
                        ?>
                        </td>
                        <td><?php echo htmlspecialchars($row['existencia_actual']); ?></td>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr>
                    <td colspan="6">No se encontraron resultados.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>

    <h3>CONSULTA AGRUPADA</h3>
    <table class="table table-striped">
        <thead>
            <tr id="tr-info">
                <th>Mes-año de la venta</th>
                <th>Categoría</th>
                <th>Ventas</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($result_agrupado->num_rows > 0): ?>
                <?php while ($row = $result_agrupado->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($row['mes_anio']); ?></td>
                        <td><?php echo htmlspecialchars($row['categoria']); ?></td>
                        <td><?php echo htmlspecialchars($row['total_ventas']); ?></td>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr>
                    <td colspan="3">No se encontraron resultados.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
<?php else: ?>
    <div class="alert alert-info mt-4" role="alert">
        Utiliza los filtros para ver resultados de tus ventas.
    </div>
<?php endif; ?>