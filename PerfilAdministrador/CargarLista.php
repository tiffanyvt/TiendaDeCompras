<?php
include '..//ConexionDB.php';
session_start();

$usuario = $_SESSION['nombre_usuario'];

// Consultar las listas de deseos del usuario
$query = $conn->prepare("SELECT id, nombre_lista, visibilidad FROM listas_deseos WHERE usuario = ?");
$query->bind_param("s", $usuario);
$query->execute();
$result = $query->get_result();

while ($row = $result->fetch_assoc()) {
    echo "
    <div class='card mb-3'>
        <div class='card-body'>
            <h5 class='card-title'>Lista: " . htmlspecialchars($row['nombre_lista']) . "</h5>
            <div class='form-group'>
                <label>Visibilidad:</label>
                <select class='form-control visibility-select' data-lista-id='" . $row['id'] . "'>
                    <option value='1'" . ($row['visibilidad'] == 1 ? ' selected' : '') . ">Pública</option>
                    <option value='0'" . ($row['visibilidad'] == 0 ? ' selected' : '') . ">Privada</option>
                </select>
            </div>
        </div>
    </div>";
}

$query->close();
$conn->close();
?>
