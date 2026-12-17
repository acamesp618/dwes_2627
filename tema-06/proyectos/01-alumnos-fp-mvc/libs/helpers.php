<?php
declare(strict_types=1);

// Funciones auxiliares disponibles en toda la aplicación (controladores y vistas).

/** Escapa un valor para imprimirlo en HTML de forma segura (previene XSS). */
function e(mixed $valor): string
{
    return htmlspecialchars((string) $valor, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/** Genera una URL absoluta de la aplicación: url('alumno/show/3'). */
function url(string $ruta = ''): string
{
    return URL . ltrim($ruta, '/');
}

/** URL de un recurso público: asset('vendor/bootstrap-5.2.3/css/bootstrap.min.css'). */
function asset(string $ruta): string
{
    return URL . 'public/' . ltrim($ruta, '/');
}

/** Indica si el controlador actual coincide con el indicado (para marcar el menú). */
function es_activo(string $controlador): bool
{
    return App::$controladorActual === $controlador;
}

/** Guarda un mensaje flash que se mostrará en la siguiente petición. Tipos: success, danger, warning, info. */
function flash(string $tipo, string $texto): void
{
    $_SESSION['flash'][] = ['tipo' => $tipo, 'texto' => $texto];
}

/** Recupera y borra los mensajes flash pendientes. */
function flash_pull(): array
{
    $mensajes = $_SESSION['flash'] ?? [];
    unset($_SESSION['flash']);
    return $mensajes;
}

/** Redirige a una ruta de la aplicación y termina la ejecución. */
function redirect(string $ruta = ''): never
{
    header('Location: ' . url($ruta));
    exit;
}
