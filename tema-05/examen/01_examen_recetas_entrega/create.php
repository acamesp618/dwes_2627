<?php

/*
    Controlador: create.php
    Descripción: Recoge el formulario POST, inserta la receta y muestra el listado actualizado
*/

declare(strict_types=1);

require_once 'config/configDB.php';
require_once 'class/Conexion.php';
require_once 'class/Receta.php';
require_once 'models/RecetaModel.php';

$titulo = trim($_POST['titulo'] ?? '');
$descripcion = trim($_POST['descripcion'] ?? '');
$tiempo_minutos = (int) ($_POST['tiempo_minutos'] ?? 0);
$raciones = (int) ($_POST['raciones'] ?? 1);
$dificultad = $_POST['dificultad'] ?? 'facil';
$categoria_id = (int) ($_POST['categoria_id'] ?? 0);
$ingredientes = $_POST['ingredientes'] ?? [];

$receta = new Receta(null, $titulo, $descripcion, $tiempo_minutos, $raciones, $dificultad, $categoria_id);

try {
    $db = new Conexion();
    $recetaModel = new RecetaModel($db->getConexion());

    if ($recetaModel->createReceta($receta, $ingredientes)) {
        $notify = 'Receta añadida correctamente';
    } else {
        $error = 'Error al añadir la nueva receta';
    }

    $recetas = $recetaModel->obtenerRecetas();

    require_once __DIR__ . '/views/index.view.php';

} catch (Exception $e) {
    require_once __DIR__ . '/views/error.view.php';

} finally {
    if (isset($db)) {
        $db = null;
    }
}
