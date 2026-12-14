<?php

/*
    Controlador: delete.php
    Descripción: Elimina un producto de la tabla productos
    Parámetros en URL (método GET):
        - id - producto que quiero eliminar
*/

declare(strict_types=1);

require_once 'config/configDB.php';
require_once 'class/Conexion.php';
require_once 'class/Producto.php';
require_once 'models/ProductoModel.php';

try {
    // Obtengo el id del producto
    $id = isset($_GET['id']) ? (int) $_GET['id'] : null;

    if (!$id) {
        throw new Exception('Id de producto no válido');
    }

    // Crear conexión
    $db = new Conexion();

    // Cargar el modelo
    $productoModel = new ProductoModel($db->getConexion());

    // Eliminar producto
    if ($productoModel->deleteProducto($id)) {
        $notify = 'Producto eliminado correctamente';
    } else {
        $error = 'Error al eliminar el producto';
    }

    // Obtener listado actualizado
    $productos = $productoModel->obtenerProductos();

    // Carga de la vista
    require_once __DIR__ . '/views/index.view.php';

} catch (Exception $e) {
    require_once __DIR__ . '/views/error.view.php';
} finally {
    if (isset($db)) {
        $db->cerrarConexion();
    }
}