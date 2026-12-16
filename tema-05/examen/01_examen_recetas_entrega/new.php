<?php

/*
    Controlador: new.php
    Descripción: Obtiene categorías e ingredientes y muestra el formulario para crear una receta
*/

declare(strict_types=1);

require_once 'config/configDB.php';
require_once 'class/Conexion.php';
require_once 'class/Receta.php';
require_once 'models/RecetaModel.php';

try {
    $db = new Conexion();
    $recetaModel = new RecetaModel($db->getConexion());

    $categorias = $recetaModel->obtenerCategorias();
    $ingredientes = $recetaModel->obtenerIngredientes();
    $dificultades = RecetaModel::DIFICULTADES;
    $receta = new Receta();

    require_once __DIR__ . '/views/new.view.php';

} catch (Exception $e) {
    require_once __DIR__ . '/views/error.view.php';

} finally {
    if (isset($db)) {
        $db = null;
    }
}
