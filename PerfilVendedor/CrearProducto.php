<?php
session_start();
require '../ConexionDB.php'; 

if (!isset($_SESSION['nombre_usuario'])) {
    header("Location: ../Login/Login.php");
    exit;
}
$usuarioCreadorId = $_SESSION['id']; 

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombreProducto = trim($_POST['nombreProducto']);
    $descripcionProducto = trim($_POST['descripcionProducto']);
    $tipoVenta = isset($_POST['tipoVenta']) ? 'venta' : 'cotizacion';
    $precioProducto = $tipoVenta === 'venta' ? floatval($_POST['precioProducto']) : null;
    $cantidadProducto = $tipoVenta === 'venta' ? intval($_POST['cantidadProducto']) : 1;    
    $categoriaProducto = trim($_POST['categoriaProducto']);
    $nuevaCategoria = ($categoriaProducto === 'nueva');
    $videoProducto = $_FILES['videoProducto']['name'] ?? null;

    $rutaVideo = null;
    if ($videoProducto) {
        $rutaDestinoVideo = "../videos/" . basename($_FILES['videoProducto']['name']);
        if (move_uploaded_file($_FILES['videoProducto']['tmp_name'], $rutaDestinoVideo)) {
            $rutaVideo = $rutaDestinoVideo;
        } else {
            $_SESSION['error_message'] = "Hubo un error al intentar subir el video.";
            header("Location: PerfilVendedor.php");
            exit;
        }
    }

    // MINIMO 3 IMAGENES
    $imagenes = $_FILES['imagenesProducto'];
    if (count($imagenes['name']) < 3) {
        $_SESSION['error_message'] = "Seleccione minimo 3 imagenes para subir.";
        header("Location: PerfilVendedor.php");
        exit;
    }

    $imagenesGuardadas = [];
    foreach ($imagenes['tmp_name'] as $index => $tmpName) {
        if (file_exists($tmpName)) {
            $contenidoImagen = file_get_contents($tmpName);
            $tipoImagen = $_FILES['imagenesProducto']['type'][$index];
            $imagenesGuardadas[] = [
                'contenido' => $contenidoImagen,
                'tipo' => $tipoImagen
            ];
        } else {
            $_SESSION['error_message'] = "Hubo un error en el proceso de la imagen: " . $_FILES['imagenesProducto']['name'][$index];
            header("Location: PerfilVendedor.php");
            exit;
        }
    }

    if ($nuevaCategoria) {
        $nombreNuevaCategoria = trim($_POST['nombreNuevaCategoria']);
        $descripcionNuevaCategoria = trim($_POST['descripcionNuevaCategoria']);

        $queryNuevaCategoria = "INSERT INTO categorias (nombre, descripcion, id_creador) VALUES (?, ?, ?)";
        $stmtNuevaCategoria = $conn->prepare($queryNuevaCategoria);
        $stmtNuevaCategoria->bind_param("ssi", $nombreNuevaCategoria, $descripcionNuevaCategoria, $usuarioCreadorId);

        if (!$stmtNuevaCategoria->execute()) {
            $_SESSION['error_message'] = "Error al crear la nueva categoría: " . $stmtNuevaCategoria->error;
            $stmtNuevaCategoria->close();
            header("Location: PerfilVendedor.php");
            exit;
        }

        $categoriaProducto = $nombreNuevaCategoria; 
        $stmtNuevaCategoria->close();
    }

    $queryProducto = "INSERT INTO productos (nombre, descripcion, categoria, tipo_venta, precio, cantidad, video, vendedor) VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
    $stmtProducto = $conn->prepare($queryProducto);
    $stmtProducto->bind_param(
        "ssssdisi",
        $nombreProducto,
        $descripcionProducto,
        $categoriaProducto,
        $tipoVenta,
        $precioProducto,
        $cantidadProducto,
        $rutaVideo,
        $usuarioCreadorId
    );

    if ($stmtProducto->execute()) {
        $idProducto = $stmtProducto->insert_id; 

        $queryImagen = "INSERT INTO imagenes (id_producto, contenido, tipo_imagen) VALUES (?, ?, ?)";
        $stmtImagen = $conn->prepare($queryImagen);

        foreach ($imagenesGuardadas as $imagen) {
            $stmtImagen->bind_param("iss", $idProducto, $imagen['contenido'], $imagen['tipo']);
            if (!$stmtImagen->execute()) {
                $_SESSION['error_message'] = "Hubo un error al guardar la imagen: " . $stmtImagen->error;
                $stmtImagen->close();
                header("Location: PerfilVendedor.php");
                exit;
            }
        }
        $stmtImagen->close();

        $_SESSION['success_message'] = "El producto fue creado exitosamente.";
    } else {
        $_SESSION['error_message'] = "Hubo un error al crear el producto: " . $stmtProducto->error;
    }
    $stmtProducto->close();

    header("Location: PerfilVendedor.php");
    exit;
}
?>
