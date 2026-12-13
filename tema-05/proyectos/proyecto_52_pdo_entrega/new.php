<?php

/*
    Controlador: new.php
    Descripción: Obtiene las categorías disponibles y muestra el formulario para crear un producto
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

    // Instancia el modelo inyectándole el objeto PDO de la conexión
    $productoModel = new ProductoModel($db->getConexion());

    // Obtiene el array asociativo de categorías para generar el desplegable del formulario
    $categorias = $productoModel->obtenerCategorias();

    // Obtiene el array asociativo de etiquetas para generar el listado de checkboxes del formulario
    $etiquetas = $productoModel->obtenerEtiquetas();

    // Instancia un objeto Producto vacío (con sus propiedades a null)
    $producto = new Producto();

    // Carga la vista con el formulario de alta de producto
    require_once __DIR__ . '/views/new.view.php';

} catch (Exception $e) {
    // Si ocurre un error en la conexión o en el modelo, desvía a la vista de error
    require_once __DIR__ . '/views/error.view.php';

} finally {
    // Cierra la conexión solo si llegó a establecerse correctamente
    if (isset($db)) {
        $db = null;
    }
}