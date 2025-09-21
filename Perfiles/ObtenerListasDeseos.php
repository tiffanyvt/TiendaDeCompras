<?php
require '../ConexionDB.php';

function obtenerListasDeseosPublicas($id_usuario, $conn) {
    $listas_deseos = [];

    $query_listas = "SELECT * FROM listas_deseos WHERE id_usuario = ? AND estadolista = 1";
    $stmt = $conn->prepare($query_listas);
    $stmt->bind_param("i", $id_usuario);
    $stmt->execute();
    $result_listas = $stmt->get_result();

    if ($result_listas->num_rows > 0) {
        while ($lista = $result_listas->fetch_assoc()) {
            // Agregar productos de la lista
            $query_productos = "
                SELECT productos.* 
                FROM listas_deseos_productos 
                INNER JOIN productos ON listas_deseos_productos.id_producto = productos.id_producto 
                WHERE listas_deseos_productos.id_lista = ?";
            $stmt_prod = $conn->prepare($query_productos);
            $stmt_prod->bind_param("i", $lista['id_lista']);
            $stmt_prod->execute();
            $result_productos = $stmt_prod->get_result();

            $productos = [];
            while ($producto = $result_productos->fetch_assoc()) {
                $productos[] = [
                    'nombre' => $producto['nombre'],
                    'descripcion' => $producto['descripcion'],
                    'precio' => $producto['precio'],
                    'tipo_venta' => $producto['tipo_venta']
                ];
            }

            $listas_deseos[] = [
                'nombre_lista' => $lista['nombre_lista'],
                'descripcion' => $lista['descripcion'],
                'productos' => $productos
            ];
        }
    }
    return $listas_deseos;
    
}
