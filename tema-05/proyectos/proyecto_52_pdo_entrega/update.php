<?php

/*
    Controlador: update.php
    Descripción: Recoge los datos modificados del formulario y actualiza el producto y sus etiquetas
    Parámetros GET:
        - id (int): Identificador del producto a actualizar
*/

// Activa el tipado estricto
declare(strict_types=1);

require_once 'config/configDB.php';
require_once 'class/Conexion.php';
require_once 'class/Producto.php';
require_once 'models/ProductoModel.php';

// Recoge el parámetro id de la URL (GET) y lo convierte a entero
$id = isset($_GET['id']) ? (int) $_GET['id'] : null;

// Recoge los datos enviados por POST
$nombre = $_POST['nombre'] ?? null;
$descripcion = $_POST['descripcion'] ?? null;
$precio = isset($_POST['precio']) ? (float) $_POST['precio'] : null;
$stock = isset($_POST['stock']) ? (int) $_POST['stock'] : null;
$categoria_id = isset($_POST['categoria_id']) ? (int) $_POST['categoria_id'] : null;
$etiquetas = $_POST['etiquetas'] ?? [];

// Instancia un objeto Producto con los nuevos valores
$producto = new Producto(
    null,
    $nombre,
    $descripcion,
    $precio,
    $stock,
    $categoria_id
);

try {
    if (!$id) {
        throw new RuntimeException('Identificador de producto no válido.');
    }

    // Instancia la clase Conexion y abre la conexión con MySQL
    $db = new Conexion();

    // Instancia el modelo inyectándole el objeto PDO de la conexión
    $productoModel = new ProductoModel($db->getConexion());

    // Ejecuta la actualización del producto y sus etiquetas en una transacción
    if ($productoModel->updateProducto($producto, $id, $etiquetas)) {
        $notify = 'Producto actualizado correctamente';
    } else {
        $error = 'Error al actualizar el producto';
    }

    // Obtiene de nuevo la lista actualizada de productos
    $productos = $productoModel->obtenerProductos();

    // Carga la vista principal con la tabla de productos y el mensaje resultante
    require_once __DIR__ . '/views/index.view.php';

} catch (Exception $e) {
    require_once __DIR__ . '/views/error.view.php';

} finally {
    if (isset($db)) {
        $db = null;
    }
}