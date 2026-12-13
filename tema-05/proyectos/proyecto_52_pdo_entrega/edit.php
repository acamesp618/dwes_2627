<?php

/*
    Controlador: edit.php
    Descripción: Obtiene los datos de un producto por su ID y los carga en el formulario de edición
    Parámetros GET:
        - id (int): Identificador del producto a editar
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

    // Recupera el objeto Producto correspondiente al ID indicado
    $producto = $productoModel->readProducto($id);

    if (!$producto) {
        throw new RuntimeException('El producto solicitado no existe.');
    }

    // Obtiene las categorías, todas las etiquetas y los IDs de etiquetas asignadas al producto
    $categorias = $productoModel->obtenerCategorias();
    $etiquetas = $productoModel->obtenerEtiquetas();
    $etiquetasProducto = $productoModel->obtenerEtiquetasProducto($id);

    // Carga la vista con el formulario de edición
    require_once __DIR__ . '/views/edit.view.php';

} catch (Exception $e) {
    require_once __DIR__ . '/views/error.view.php';

} finally {
    if (isset($db)) {
        $db = null;
    }
}