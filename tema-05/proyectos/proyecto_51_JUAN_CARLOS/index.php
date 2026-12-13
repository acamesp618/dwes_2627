<?php

/*
    Controlador: index.php
    Descripción: Obtiene el listado completo de productos y carga la vista principal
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
try {
    // Instancia la clase Conexion y abre la conexión con MySQL
    $db = new Conexion();

    // Instancia el modelo inyectándole el objeto mysqli de la conexión
    $productoModel = new ProductoModel($db->getConexion());

    // Obtiene el objeto mysqli_result con todos los productos y su categoría
    $productos = $productoModel->obtenerProductos();

    // Carga la vista principal que muestra la tabla de productos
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