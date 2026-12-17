<?php

/**
 * Controlador de errores. Se llama "Errores" (y no "Error") porque Error es una clase interna de PHP.
 * Lo invoca App (no es accesible desde la URL).
 */
class Errores extends Controller
{
    public function mostrar(string $mensaje = '', int $codigo = 404): void
    {
        $titulos = [
            404 => 'Recurso no encontrado',
            405 => 'Método no permitido',
            500 => 'Error interno del servidor',
        ];

        $this->view->titulo  = 'Error ' . $codigo;
        $this->view->codigo  = $codigo;
        $this->view->subtitulo = $titulos[$codigo] ?? 'Se ha producido un error';
        $this->view->detalle = $mensaje;
        $this->view->render('error/index');
    }
}
