<?php
require '../ConexionDB.php';

if (!isset($_SESSION['nombre_usuario'])) {
    header("Location: ../Login/Login.php");
    exit;
}

// Consultar los productos autorizados (estado 'autorizado') y el administrador que los autorizó
$query = "SELECT p.id_producto, p.nombre, p.tipo_venta, p.cantidad, p.precio, p.fecha_creacion, u.nombre_usuario 
          FROM productos p
          LEFT JOIN usuarios u ON p.id_adminautorizado = u.id
          WHERE p.estado = 'autorizado'";

$stmt = $conn->prepare($query);
$stmt->execute();
$result = $stmt->get_result();

// Mostrar los productos autorizados
if ($result->num_rows > 0) {
    echo "<table class='table table-striped'>
        <thead>
            <tr id='tr-info'>
                <th>Nombre del producto</th>
                <th>Tipo de venta</th>
                <th>Cantidad</th>
                <th>Costo</th>
                <th>Fecha de creación</th>
                <th>Autorizado por</th>
            </tr>
        </thead>
        <tbody>";

while ($row = $result->fetch_assoc()) {
    echo "<tr>
            <td>" . htmlspecialchars($row['nombre']) . "</td>
            <td>" . htmlspecialchars($row['tipo_venta']) . "</td>
            <td>" . htmlspecialchars($row['cantidad']) . "</td>
            <td>" . htmlspecialchars($row['precio']) . "</td>
            <td>" . htmlspecialchars($row['fecha_creacion']) . "</td>
            <td>" . htmlspecialchars($row['nombre_usuario']) . "</td>
          </tr>";
}
    echo "</tbody></table>";

} else {
    echo "<p>No hay productos autorizados.</p>";
}
?>
