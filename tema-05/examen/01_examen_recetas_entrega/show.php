<?php

/*
    Controlador: show.php
    Descripción: Obtiene el detalle completo de una receta por ID y carga la vista de consulta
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

    // Lanza el metodo para mostrar la receta con el id
    $receta = $recetaModel->showReceta($id);

    // Si la receta no exista lanza Exception
    if ($receta === null) {
        throw new Exception('No se ha encontrado la receta solicitada.');
    }

    // Cargamos la vista
    require_once __DIR__ . '/views/show.view.php';

} catch (Exception $e) {
    require_once __DIR__ . '/views/error.view.php';

} finally {
    if (isset($db)) {
        $db = null;
    }
}
