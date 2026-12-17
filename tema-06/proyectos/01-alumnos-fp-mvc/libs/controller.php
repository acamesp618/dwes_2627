<?php
declare(strict_types=1);

/** Controlador base. Cada controlador hereda de aquí y define sus acciones públicas. */
class Controller
{
    protected View $view;
    protected ?Model $model = null;

    public function __construct()
    {
        $this->view = new View();
    }

    /** Carga models/{nombre}.model.php y crea {nombre}Model, si existe. */
    public function loadModel(string $nombre): void
    {
        $fichero = ROOT . 'models/' . $nombre . '.model.php';

        if (is_file($fichero)) {
            require_once $fichero;
            $clase = $nombre . 'Model';
            $this->model = new $clase();
        }
    }

    /** Exige un método HTTP concreto (p. ej. POST para borrar). Lanza 405 si no coincide. */
    protected function requireMethod(string $metodo): void
    {
        if (strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET') !== strtoupper($metodo)) {
            header('Allow: ' . strtoupper($metodo));
            throw new HttpException("Este recurso sólo admite el método {$metodo}.", 405);
        }
    }
}
