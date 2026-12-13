<?php

/*
    Controlador: filter.php
    Descripción: Muestra el listado de productos que contienen la expresión de búsqueda en alguno de sus campos
    Parámetros GET:
        - expresion (string): Texto a buscar
*/

// Activa el tipado estricto
declare(strict_types=1);

require_once 'config/configDB.php';
require_once 'class/Conexion.php';
require_once 'class/Producto.php';
require_once 'models/ProductoModel.php';

// Recoge y limpia el parámetro expresion de la URL (GET)
$expresion = trim($_GET['expresion'] ?? '');

try {
    // Instancia la clase Conexion y abre la conexión con MySQL
    $db = new Conexion();

    // Instancia el modelo inyectándole el objeto PDO de la conexión
    $productoModel = new ProductoModel($db->getConexion());

    // Obtiene los productos que coinciden con la expresión
    $productos = $productoModel->filterProductos($expresion);

    // Define la notificación con la expresión filtrada
    $notify = 'Resultados de la búsqueda: ' . htmlspecialchars($expresion, ENT_QUOTES, 'UTF-8');

    // Carga la vista principal con la tabla de productos y el mensaje resultante
    require_once __DIR__ . '/views/index.view.php';

} catch (Exception $e) {
    require_once __DIR__ . '/views/error.view.php';

} finally {
    if (isset($db)) {
        $db = null;
    }
}