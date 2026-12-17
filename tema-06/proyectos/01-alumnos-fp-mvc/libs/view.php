<?php
declare(strict_types=1);

/**
 * Vista. Los controladores pasan datos con $this->view->clave = valor
 * (o render('vista', ['clave' => valor])) y la vista los lee como $this->clave o $clave.
 * La vista se inserta dentro del layout template/layouts/main.layout.php.
 */
class View
{
    private array $data = [];

    public function __set(string $nombre, mixed $valor): void
    {
        $this->data[$nombre] = $valor;
    }

    public function __get(string $nombre): mixed
    {
        return $this->data[$nombre] ?? null;
    }

    public function __isset(string $nombre): bool
    {
        return isset($this->data[$nombre]);
    }

    /** Renderiza views/{nombre}.php dentro del layout principal. */
    public function render(string $nombre, array $data = []): void
    {
        $this->data = array_merge($this->data, $data);

        $contenido = $this->capture(ROOT . 'views/' . $nombre . '.php');
        require ROOT . 'template/layouts/main.layout.php';
    }

    /** Incluye un fragmento reutilizable: template/partials/{nombre}.partial.php */
    public function partial(string $nombre): void
    {
        $fichero = ROOT . 'template/partials/' . $nombre . '.partial.php';
        if (!is_file($fichero)) {
            throw new HttpException("No existe el partial '{$nombre}'.", 500);
        }
        require $fichero;
    }

    private function capture(string $fichero): string
    {
        if (!is_file($fichero)) {
            throw new HttpException('No existe la vista: ' . basename(dirname($fichero)) . '/' . basename($fichero), 500);
        }

        extract($this->data, EXTR_SKIP);
        ob_start();
        try {
            require $fichero;
        } catch (Throwable $e) {
            ob_end_clean();
            throw $e;
        }
        return ob_get_clean();
    }
}
