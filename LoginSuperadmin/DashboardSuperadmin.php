<?php
session_start();
require '../ConexionDB.php';

// CERRAR SESION
if (isset($_GET['logout'])) {
    session_unset();
    session_destroy();
    header("Location: ../LoginSuperadmin/LoginSuperadmin.php");
    exit;
}

if (!isset($_SESSION['rol_id']) || $_SESSION['rol_id'] != 1) {
    header("Location: LoginSuperadmin.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['accion'], $_POST['usuario_id'])) {
    $usuarioId = intval($_POST['usuario_id']);
    $nuevaEstado = $_POST['accion'] === 'aprobar' ? 1 : 2;

    $stmt = $conn->prepare("UPDATE usuarios SET estado_admin = ? WHERE id = ? AND rol_id = 2");
    $stmt->bind_param("ii", $nuevaEstado, $usuarioId);
    $stmt->execute();
    $stmt->close();

    header("Location: DashboardSuperadmin.php");
    exit;
}

// Obtener admins pendientes
$query = "SELECT id, nombre_usuario, correo, nombre_completo, fecha_registro 
          FROM usuarios 
          WHERE rol_id = 2 AND estado_admin = 0 
          ORDER BY fecha_registro ASC";
$result = $conn->query($query);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>Dashboard - Super Administrador</title>
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet"/>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
    <link rel="stylesheet" href="Dashboard.css">
</head>

<body>
    <!--..............NAVBAR............-->
<nav class="navbar navbar-expand-lg">
    <a class="navbar-brand" href="../LoginSuperadmin/DashboardSuperadmin.php">
        <img src="../link2shop.png" alt="Logo">
    </a>

    <h1 class="text-center">Super Administrador</h1>

    <div class="collapse navbar-collapse" id="navbarNav">
        <!-- PERFIL Y CERRAR SESION A LA DERECHA -->
        <ul class="navbar-nav">
            <li class="nav-item">
                <a class="nav-link" href="?logout=true">
                    <i class="bi bi-box-arrow-right" title="Cerrar sesión" style="font-size: 24px;"></i>
                </a>
            </li>
        </ul>
    </div>
</nav>

    <div class="container">
        <h1>Solicitudes para ser Administrador en Link 2 Shop</h1>

        <?php if ($result && $result->num_rows > 0): ?>
            <table class="table table-bordered table-hover">
                <thead class="thead-dark">
                    <tr>
                        <th>ID</th>
                        <th>Nombre completo</th>
                        <th>Correo electrónico</th>
                        <th>Usuario</th>
                        <th>Fecha de la petición</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                <?php while ($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?= $row['id'] ?></td>
                        <td><?= htmlspecialchars($row['nombre_completo']) ?></td>
                        <td><?= htmlspecialchars($row['correo']) ?></td>
                        <td><?= htmlspecialchars($row['nombre_usuario']) ?></td>
                        <td><?= date('d/m/Y', strtotime($row['fecha_registro'])) ?></td>
                        <td>
                            <form method="POST" style="display:inline-block;">
                                <input type="hidden" name="usuario_id" value="<?= $row['id'] ?>">
                                <button type="submit" name="accion" value="aprobar" class="btn btn-aprobar">Aprobar</button>
                            </form>
                            <form method="POST" style="display:inline-block;">
                                <input type="hidden" name="usuario_id" value="<?= $row['id'] ?>">
                                <button type="submit" name="accion" value="rechazar" class="btn btn-rechazar">Rechazar</button>
                            </form>
                        </td>
                    </tr>
                <?php endwhile; ?>
                </tbody>
            </table>
        <?php else: ?>
            <div class="alert alert-info">No hay solicitudes pendientes.</div>
        <?php endif; ?>
    </div>
</body>
</html>
