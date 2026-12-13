<?php

/*
    Controlador: delete.php
    Descripción: Elimina un producto de la base de datos y muestra de nuevo el listado
    Parámetros GET:
        - id (int): Identificador del producto a eliminar
*/

// Activa el tipado estricto
declare(strict_types=1);

// Incluye la configuración de la base de datos
require_once 'config/configDB.php';
// Incluye la clase de conexión a la base de datos
require_once 'class/Conexion.php';
// Incluye la entidad Producto
require_once 'class/Producto.php';
// Incluye el modelo de acceso a datos de productos
require_once 'models/ProductoModel.php';

// Recoge el parámetro id de la URL (GET) y lo convierte a entero
$id = (int) $_GET['id'] ?? null;

try {
    // Instancia la clase Conexion y abre la conexión con MySQL
    $db = new Conexion();

    // Instancia el modelo inyectándole el objeto mysqli de la conexión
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
    // Si ocurre un error en la conexión o en el modelo, desvía a la vista de error
    require_once __DIR__ . '/views/error.view.php';

} finally {
    // Cierra la conexión solo si llegó a establecerse correctamente
    if (isset($db)) {
        $db->cerrarConexion();
    }
}
