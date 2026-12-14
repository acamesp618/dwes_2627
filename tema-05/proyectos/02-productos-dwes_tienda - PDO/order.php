<?php

/*
    Controlador: order.php
    Descripción: Ordena los productos según el criterio seleccionado
    Parámetros en URL (método GET):
        - criterio - número de columna (1..6)
*/

declare(strict_types=1);

require_once 'config/configDB.php';
require_once 'class/Conexion.php';
require_once 'class/Producto.php';
require_once 'models/ProductoModel.php';

try {
    // Obtengo el criterio de ordenación
    $criterio = isset($_GET['criterio']) ? (int) $_GET['criterio'] : 1;

    $nombresCriterio = [
        1 => 'Id',
        2 => 'Nombre',
        3 => 'Descripción',
        4 => 'Categoría',
        5 => 'Stock',
        6 => 'Precio'
    ];

    if (!isset($nombresCriterio[$criterio])) {
        throw new Exception('Criterio de ordenación no válido');
    }

    // Crear conexión
    $db = new Conexion();

    // Cargar el modelo
    $productoModel = new ProductoModel($db->getConexion());

    // Obtener productos ordenados
    $productos = $productoModel->orderProductos($criterio);
    $notify = 'Productos ordenados por: ' . $nombresCriterio[$criterio];

    // Carga de la vista
    require_once __DIR__ . '/views/index.view.php';

} catch (Exception $e) {
    require_once __DIR__ . '/views/error.view.php';
} finally {
    if (isset($db)) {
        $db->cerrarConexion();
    }
}