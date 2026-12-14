<?php

/*
    Controlador: update.php
    Descripción: acutaliza los detalles de un producto
    Parámetros en URL (método GET):
        - id - producto que quiero actualizar
*/

declare(strict_types=1);

// Carga configuración de la BD, la clase Conexion y el modelo Producto
require_once 'config/configDB.php';
require_once 'class/Conexion.php';
require_once 'class/Producto.php';
require_once 'models/ProductoModel.php';

// Obtengo el id del producto
$id = $_GET['id'] ?? null; 

// Recoger datos del formulario
$nombre = $_POST['nombre'] ?? null;
$descripcion = $_POST['descripcion'] ?? null;
$precio = $_POST['precio'] ?? null;
$stock = $_POST['stock'] ?? null;
$categoria_id = $_POST['categoria_id'] ?? null;

// Validamos los detalles del formulario

// Creo un objeto de la clase producto a partir de los detalles del formulario
$producto = new Producto (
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

// Acutalizo el producto
$producto = $productoModel->updateProducto($producto, $id);

// Carga de la vista 
require_once __DIR__ . '/views/index.view.php';