<?php

/*
    Controlador: delete.php
    Descripción: Elimina un producto de la base de datos y muestra de nuevo el listado
    Parámetros GET:
        - id (int): Identificador del producto a eliminar
*/

// Activa el tipado estricto
declare(strict_types=1);

require_once 'config/configDB.php';
require_once 'class/Conexion.php';
require_once 'class/Producto.php';
require_once 'models/ProductoModel.php';

// Recoge el parámetro id de la URL (GET) y lo convierte a entero
$id = isset($_GET['id']) ? (int) $_GET['id'] : null;

try {
    if (!$id) {
        throw new RuntimeException('Identificador de producto no válido.');
    }

    // Instancia la clase Conexion y abre la conexión con MySQL
    $db = new Conexion();

    // Instancia el modelo inyectándole el objeto PDO de la conexión
    $productoModel = new ProductoModel($db->getConexion());

    // Ejecuta la eliminación del producto en la BD y asigna el mensaje de éxito o error
    if ($productoModel->deleteProducto($id)) {
        $notify = 'Producto eliminado correctamente';
    } else {
        $error = 'Error al eliminar el producto';
    }

    // Obtiene de nuevo la lista actualizada de productos para mostrarla en la vista
    $productos = $productoModel->obtenerProductos();

    // Carga la vista principal con la tabla de productos y el mensaje resultante
    require_once __DIR__ . '/views/index.view.php';

} catch (Exception $e) {
    require_once __DIR__ . '/views/error.view.php';

} finally {
    if (isset($db)) {
        $db = null;
    }
}