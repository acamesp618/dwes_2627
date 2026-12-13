<?php

/*
    Controlador: filter.php
    Descripción: Muestra el listado de productos que contienen la expresión de búsqueda en alguno de sus campos
    Parámetros GET:
        - expresion (string): Texto a buscar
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

// Recoge el parámetro expresion de la URL (GET)
$expresion = $_GET['expresion'] ?? '';

try {
    // Instancia la clase Conexion y abre la conexión con MySQL
    $db = new Conexion();

    // Instancia el modelo inyectándole el objeto mysqli de la conexión
    $productoModel = new ProductoModel($db->getConexion());

    // Obtiene los productos que coinciden con la expresión
    $productos = $productoModel->filterProductos($expresion);

    // Define la notificación con la expresión filtrada
    $notify = 'Resultados de la búsqueda: ' . $expresion;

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
