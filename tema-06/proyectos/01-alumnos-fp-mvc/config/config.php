<?php
// Configuración básica de la aplicación MVC

// Entorno: true muestra detalle de los errores; false muestra mensajes genéricos
define('DEBUG', true);

// URL base calculada automáticamente (termina siempre en "/")
$esHttps = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off');
$host    = $_SERVER['HTTP_HOST'] ?? 'localhost';
$base    = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/')), '/');
define('URL', ($esHttps ? 'https://' : 'http://') . $host . $base . '/');

// Base de datos
define('HOST', 'localhost');
define('DB', 'fp');
define('USER', 'user_dwes_mvc');
define('PASSWORD', '123456');
define('CHARSET', 'utf8mb4');

// Controlador y método por defecto
define('DEFAULT_CONTROLLER', 'main');
define('DEFAULT_METHOD', 'render');

// Nombre de la aplicación (menú, títulos)
define('APP_NAME', 'MVC - Proyecto 6.1. - CRUD de alumnos FP');

ini_set('display_errors', DEBUG ? '1' : '0');
error_reporting(E_ALL);
