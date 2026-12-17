<?php
declare(strict_types=1);

// Front controller: único punto de entrada de la aplicación.

define('ROOT', __DIR__ . DIRECTORY_SEPARATOR);

require_once ROOT . 'config/config.php';
require_once ROOT . 'libs/autoload.php';
require_once ROOT . 'libs/helpers.php';

session_start();

$app = new App();
$app->run();
