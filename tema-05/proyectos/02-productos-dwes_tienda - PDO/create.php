<?php

/*
    Controlador: create.php
    Descripción: Añade un nuevo producto a la tabla productos
*/

declare(strict_types=1);

// Carga configuración de la BD, la clase Conexion y el modelo Producto
require_once 'config/configDB.php';
require_once 'class/Conexion.php';
require_once 'class/Producto.php';
require_once 'models/ProductoModel.php';

// Recoger datos del formulario y convertir tipos
$nombre = $_POST['nombre'] ?? null;
$descripcion = $_POST['descripcion'] ?? null;
$precio = isset($_POST['precio']) && $_POST['precio'] !== '' ? (float) $_POST['precio'] : null;
$stock = isset($_POST['stock']) && $_POST['stock'] !== '' ? (int) $_POST['stock'] : null;
$categoria_id = isset($_POST['categoria_id']) && $_POST['categoria_id'] !== '' ? (int) $_POST['categoria_id'] : null;

// Creo un objeto de la clase producto a partir de los detalles del formulario
$producto = new Producto(
    null,
    $nombre,
    $descripcion,
    $precio,
    $stock,
    $categoria_id
);

// Crear conexión
$db = new Conexion();

// Cargar el modelo
$productoModel = new ProductoModel($db->getConexion());

// Uso el método createProducto para añadir nuevo producto
if ($productoModel->createProducto($producto)) {
    $notify = 'Producto añadido correctamente';
} else {
    $error = 'Error al añadir el nuevo producto';
}

// Obtener el listado actualizado para la vista
$productos = $productoModel->obtenerProductos();

// Carga de la vista 
require_once __DIR__ . '/views/index.view.php';