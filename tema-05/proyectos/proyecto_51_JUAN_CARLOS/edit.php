<?php

/*
    Controlador: edit.php
    Descripción: Obtiene los datos de un producto por su ID y los carga en el formulario de edición
    Parámetros GET:
        - id (int): Identificador del producto a editar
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

    // Recupera de la base de datos el objeto Producto correspondiente al ID indicado
    $producto = $productoModel->readProducto($id);

    // Obtiene el array asociativo de categorías para poblar el desplegable del formulario
    $categorias = $productoModel->obtenerCategorias();

    // Carga la vista con el formulario de edición relleno con los datos del producto
    require_once __DIR__ . '/views/edit.view.php';

} catch (Exception $e) {
    // Si ocurre un error en la conexión o en el modelo, desvía a la vista de error
    require_once __DIR__ . '/views/error.view.php';

} finally {
    // Cierra la conexión solo si llegó a establecerse correctamente
    if (isset($db)) {
        $db->cerrarConexion();
    }
}