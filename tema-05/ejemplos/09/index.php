<?php

/*
    Ejemplo: uso de la clase mysqli_result
    Descripción: Permite mostrar el resultado de una consulta a la base de datos utilizando la clase mysqli_result.
*/

// Obliga a que se declaren los tipos de datos de las variables y parámetros de las funciones
declare(strict_types=1);

// Configuración de mysqli para lanzar excepciones
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

// Conexión a la base de datos
$conexion = new mysqli('localhost', 'user_dwes_tienda', '123456', 'dwes_tienda');

// No hace falta comprobar si hay errores en la conexión, ya que se ha configurado mysqli para que lance excepciones en caso de error
// juego de caracteres en español UTF-8
$conexion->set_charset('utf8mb4');

// Vamos a consultar los productos por categoria_id
$categoria_id = 1;

// Consulta a la base de datos
$sql_productos = '
                    SELECT 
                        productos.id, 
                        productos.nombre, 
                        productos.descripcion, 
                        categorias.nombre AS categoria, 
                        productos.stock, 
                        productos.precio 
                    FROM productos 
                    INNER JOIN categorias ON productos.categoria_id = categorias.id 
                    WHERE productos.categoria_id = ?
                    ORDER BY productos.id
                ';
$stmt = $conexion->query($sql_productos);

//Vinculamos el parametro de la consulta
$stmt->bind_param('i', $categoria_id);

//Ejecutamos la consulta
$stmt->execute();

$productos = $stmt->get_result();

// Cierre de la conexión a la base de datos
$conexion->close();

// Carga de la vista 
require_once __DIR__ . '/views/index.view.php';