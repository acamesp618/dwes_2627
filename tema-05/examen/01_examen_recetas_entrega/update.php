<?php

/*
    Controlador: update.php
    Descripción: Recoge el formulario POST de edición, actualiza la receta y muestra el listado actualizado
*/

declare(strict_types=1);

require_once 'config/configDB.php';
require_once 'class/Conexion.php';
require_once 'class/Receta.php';
require_once 'models/RecetaModel.php';

// Obtenemos las respuestas del formulario
$id = (int) ($_GET['id'] ?? 0);
$titulo = trim($_POST['titulo'] ?? '');
$descripcion = trim($_POST['descripcion'] ?? '');
$tiempo_minutos = (int) ($_POST['tiempo_minutos'] ?? 0);
$raciones = (int) ($_POST['raciones'] ?? 1);
$dificultad = $_POST['dificultad'] ?? 'facil';
$categoria_id = (int) ($_POST['categoria_id'] ?? 0);
$ingredientes = $_POST['ingredientes'] ?? [];

//Establecemos una nueva receta con las respuestas como parametros
$receta = new Receta($id, $titulo, $descripcion, $tiempo_minutos, $raciones, $dificultad, $categoria_id);

try {
    // Establecemos conexion con la base de datos
    $db = new Conexion();
    $recetaModel = new RecetaModel($db->getConexion());

    // Si actualizamos la receta salta una notificacion
    if ($recetaModel->updateReceta($receta, $id, $ingredientes)) {
        $notify = 'Receta actualizada correctamente';
    
    // Si no, salta un error    
    } else {
        $error = 'Error al actualizar la receta';
    }

    // Obtenemos todas las recetas
    $recetas = $recetaModel->obtenerRecetas();

    // Cargamos el listado
    require_once __DIR__ . '/views/index.view.php';

} catch (Exception $e) {
    require_once __DIR__ . '/views/error.view.php';

} finally {
    if (isset($db)) {
        $db = null;
    }
}
