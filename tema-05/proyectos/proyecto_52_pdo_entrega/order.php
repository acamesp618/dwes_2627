<?php

/*
    Controlador: order.php
    Descripción: Muestra el listado de productos ordenado ascendentemente por la columna indicada
    Parámetros GET:
        - criterio (int): Número de columna (1: id, 2: nombre, 3: descripcion, 4: categoria, 5: etiquetas, 6: stock, 7: precio)
*/

// Activa el tipado estricto
declare(strict_types=1);

require_once 'config/configDB.php';
require_once 'class/Conexion.php';
require_once 'class/Producto.php';
require_once 'models/ProductoModel.php';

// Recoge el parámetro criterio de la URL (GET) y lo convierte a entero
$criterio = (int) ($_GET['criterio'] ?? 1);

// Nombres de las columnas según su número, para el mensaje de notificación
$columnas = [
    1 => 'Id',
    2 => 'Nombre',
    3 => 'Descripción',
    4 => 'Categoría',
    5 => 'Etiquetas',
    6 => 'Stock',
    7 => 'Precio'
];

try {
    // Instancia la clase Conexion y abre la conexión con MySQL
    $db = new Conexion();

    // Instancia el modelo inyectándole el objeto PDO de la conexión
    $productoModel = new ProductoModel($db->getConexion());

    // Obtiene los productos ordenados según el criterio recibido
    $productos = $productoModel->orderProductos($criterio);

    // Define la notificación con el criterio aplicado
    $notify = 'Productos ordenados por ' . ($columnas[$criterio] ?? $columnas[1]);

    // Carga la vista principal con la tabla de productos y el mensaje resultante
    require_once __DIR__ . '/views/index.view.php';

} catch (Exception $e) {
    require_once __DIR__ . '/views/error.view.php';

} finally {
    if (isset($db)) {
        $db = null;
    }
}