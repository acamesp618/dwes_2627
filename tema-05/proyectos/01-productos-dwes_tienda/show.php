<?php

/*
    Controlador: show.php
    Descripción: Muestra los detalles de un producto en modo solo lectura
    Parámetros en URL (método GET):
        - id - producto que quiero mostrar
*/

declare(strict_types=1);

require_once 'config/configDB.php';
require_once 'class/Conexion.php';
require_once 'class/Producto.php';
require_once 'models/ProductoModel.php';

try {
    // Obtengo el id del producto
    $id = isset($_GET['id']) ? (int) $_GET['id'] : null;

    if (!$id) {
        throw new Exception('Id de producto no válido');
    }

    // Crear conexión
    $db = new Conexion();

    // Cargar el modelo
    $productoModel = new ProductoModel($db->getConexion());

    // Obtener objeto del producto y categorías
    $producto = $productoModel->readProducto($id);
    $categorias = $productoModel->obtenerCategorias();

    // Carga de la vista
    require_once __DIR__ . '/views/show.view.php';

} catch (Exception $e) {
    require_once __DIR__ . '/views/error.view.php';
} finally {
    if (isset($db)) {
        $db->cerrarConexion();
    }
}