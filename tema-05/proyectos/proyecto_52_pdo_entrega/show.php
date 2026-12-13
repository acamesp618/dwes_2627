<?php

/*
    Controlador: show.php
    Descripción: Obtiene los datos de un producto por su ID y los muestra en modo solo lectura
    Parámetros GET:
        - id (int): Identificador del producto a mostrar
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

    // Recupera el objeto con todos los detalles del producto (categoría y etiquetas incluidas)
    $producto = $productoModel->showProducto($id);

    if (!$producto) {
        throw new RuntimeException('El producto solicitado no existe.');
    }

    // Carga la vista con el formulario de solo lectura
    require_once __DIR__ . '/views/show.view.php';

} catch (Exception $e) {
    require_once __DIR__ . '/views/error.view.php';

} finally {
    if (isset($db)) {
        $db = null;
    }
}