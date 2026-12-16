<?php

/*
    Controlador: delete.php
    Descripción: Elimina una receta por ID y muestra el listado actualizado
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

    // Eliminamos la receta si existe con notificacion y si no, lanza un error
    if ($recetaModel->deleteReceta($id)) {
        $notify = 'Receta eliminada correctamente';
    } else {
        $error = 'No se ha encontrado la receta a eliminar';
    }

    //Recargamos todas las recetas
    $recetas = $recetaModel->obtenerRecetas();

    // Cargamos la vista
    require_once __DIR__ . '/views/index.view.php';

} catch (Exception $e) {
    require_once __DIR__ . '/views/error.view.php';

} finally {
    if (isset($db)) {
        $db = null;
    }
}
