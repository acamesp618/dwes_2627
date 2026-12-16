<?php

/*
    Controlador: edit.php
    Descripción: Obtiene los datos de una receta por ID y muestra el formulario de edición
*/

declare(strict_types=1);

require_once 'config/configDB.php';
require_once 'class/Conexion.php';
require_once 'class/Receta.php';
require_once 'models/RecetaModel.php';

// Recibe id por GET
$id = (int) ($_GET['id'] ?? 0);

try {
    
    // Establecemos conexion con la base de datos
    $db = new Conexion();
    $recetaModel = new RecetaModel($db->getConexion());

    $receta = $recetaModel->readReceta($id);

    // Si la receta no existe lanza Exception
    if ($receta === null) {
        throw new Exception('No se ha encontrado la receta solicitada.');
    }

    // Obtenemos las categorias
    $categorias = $recetaModel->obtenerCategorias();

    // Obtenemos los ingredientes
    $ingredientes = $recetaModel->obtenerIngredientes();

    // Obtenemos los id de los ingredientes de la receta
    $ingredientes_receta = $recetaModel->obtenerIngredientesReceta($id);
    $dificultades = RecetaModel::DIFICULTADES;

    // Carga la vista
    require_once __DIR__ . '/views/edit.view.php';

} catch (Exception $e) {
    require_once __DIR__ . '/views/error.view.php';

} finally {
    if (isset($db)) {
        $db = null;
    }
}
