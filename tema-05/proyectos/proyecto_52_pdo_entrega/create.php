<?php

/*
    Controlador: create.php
    Descripción: Recoge los datos del formulario POST, inserta el nuevo producto en la BD y muestra el listado actualizado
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

// Recoge el nombre enviado por POST (o null si no existe)
$nombre = $_POST['nombre'] ?? null;
// Recoge la descripción enviada por POST (o null si no existe)
$descripcion = $_POST['descripcion'] ?? null;
// Recoge el precio enviado por POST y lo convierte a float
$precio = (float) $_POST['precio'] ?? null;
// Recoge el stock enviado por POST y lo convierte a int
$stock = (int) $_POST['stock'] ?? null;
// Recoge el ID de la categoría enviado por POST y lo convierte a int
$categoria_id = (int) $_POST['categoria_id'] ?? null;
// Recoge el array de IDs de etiquetas enviadas por POST (o un array vacío si no existe)
$etiquetas = $_POST['etiquetas'] ?? [];


// Instancia un objeto Producto con los datos recogidos del formulario (ID a null por ser autoincremental)
$producto = new Producto (
    null,
    $nombre,
    $descripcion,
    $precio,
    $stock,
    $categoria_id
);

try {
    // Instancia la clase Conexion y abre la conexión con MySQL
    $db = new Conexion();

    // Instancia el modelo inyectándole el objeto PDO de la conexión
    $productoModel = new ProductoModel($db->getConexion());

    // Inserta el producto en la BD y define el mensaje de notificación o de error según el resultado
    if ($productoModel->createProducto($producto, $etiquetas)) {
        $notify = 'Producto añadido correctamente';
    } else {
        $error = 'Error al añadir el nuevo producto';
    };

    // Obtiene de nuevo la lista actualizada de productos para mostrarla en la tabla
    $productos = $productoModel->obtenerProductos();

    // Carga la vista principal con el listado y el mensaje resultante
    require_once __DIR__ . '/views/index.view.php';

} catch (Exception $e) {
    // Si ocurre un error en la conexión o en el modelo, desvía a la vista de error
    require_once __DIR__ . '/views/error.view.php';

} finally {
    // Cierra la conexión solo si llegó a establecerse correctamente
    if (isset($db)) {
        $db = null;
    }

}