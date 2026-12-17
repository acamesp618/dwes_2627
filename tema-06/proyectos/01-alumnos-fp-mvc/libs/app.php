<?php
declare(strict_types=1);

/**
 * Enrutador / dispatcher.
 *
 * URL:  /controlador/metodo/param1/param2...
 *   - sin controlador  -> DEFAULT_CONTROLLER
 *   - sin método       -> DEFAULT_METHOD
 */
class App
{
    const CONTROLLER_PATH = ROOT . 'controllers/';
    const ERROR_CONTROLLER = 'errores';

    /** Nombre del controlador en ejecución (lo usa el menú para marcar la opción activa). */
    public static string $controladorActual = '';

    public function run(): void
    {
        try {
            $this->dispatch($this->parseUrl());
        } catch (HttpException $e) {
            $this->handleError($e->getMessage(), $e->getCode());
        } catch (Throwable $e) {
            $mensaje = DEBUG ? $e->getMessage() . ' (' . basename($e->getFile()) . ':' . $e->getLine() . ')'
                             : 'Se ha producido un error interno.';
            $this->handleError($mensaje, 500);
        }
    }

    /** Devuelve los segmentos de la URL ya limpios. */
    private function parseUrl(): array
    {
        $url = trim((string) ($_GET['url'] ?? ''), '/');
        $url = filter_var($url, FILTER_SANITIZE_URL);

        return $url === '' || $url === false ? [] : explode('/', $url);
    }

    private function dispatch(array $url): void
    {
        $nombre = strtolower($url[0] ?? '');
        if ($nombre === '' || $nombre === 'index') {
            $nombre = DEFAULT_CONTROLLER;
        }

        // Sólo letras, números y guion bajo: evita path traversal (../) y nombres raros
        if (!preg_match('/^[a-z][a-z0-9_]*$/', $nombre) || $nombre === self::ERROR_CONTROLLER) {
            throw new HttpException("El controlador '{$nombre}' no existe.", 404);
        }

        $fichero = self::CONTROLLER_PATH . $nombre . '.php';
        if (!is_file($fichero)) {
            throw new HttpException("El controlador '{$nombre}' no existe.", 404);
        }

        require_once $fichero;
        if (!class_exists($nombre, false) || !is_subclass_of($nombre, 'Controller')) {
            throw new HttpException("El controlador '{$nombre}' no es válido.", 404);
        }

        self::$controladorActual = $nombre;

        $controller = new $nombre();
        $controller->loadModel($nombre);

        $metodo = $url[1] ?? DEFAULT_METHOD;
        $params = array_slice($url, 2);

        $this->invoke($controller, $metodo, $params);
    }

    /** Valida que el método sea una acción pública y llama a la acción con los parámetros de la URL. */
    private function invoke(Controller $controller, string $metodo, array $params): void
    {
        if (!preg_match('/^[a-zA-Z][a-zA-Z0-9_]*$/', $metodo) || !method_exists($controller, $metodo)) {
            throw new HttpException("La acción '{$metodo}' no existe.", 404);
        }

        $ref = new ReflectionMethod($controller, $metodo);

        // Sólo acciones públicas y propias del controlador (no métodos heredados como loadModel)
        if (!$ref->isPublic() || $ref->isStatic() || $ref->isConstructor()
            || $ref->getDeclaringClass()->getName() === 'Controller') {
            throw new HttpException("La acción '{$metodo}' no existe.", 404);
        }

        if (count($params) < $ref->getNumberOfRequiredParameters()
            || count($params) > $ref->getNumberOfParameters()) {
            throw new HttpException("Número de parámetros incorrecto para '{$metodo}'.", 404);
        }

        $ref->invokeArgs($controller, $this->castParams($ref, $params));
    }

    /** Convierte los parámetros (siempre strings) al tipo declarado en la acción. */
    private function castParams(ReflectionMethod $ref, array $params): array
    {
        foreach ($ref->getParameters() as $i => $p) {
            if (!array_key_exists($i, $params)) {
                break;
            }
            $tipo = $p->getType();
            if ($tipo instanceof ReflectionNamedType && $tipo->getName() === 'int') {
                if (!preg_match('/^-?\d+$/', $params[$i])) {
                    throw new HttpException("El parámetro '{$p->getName()}' debe ser un número entero.", 404);
                }
                $params[$i] = (int) $params[$i];
            }
        }
        return $params;
    }

    private function handleError(string $mensaje, int $codigo): void
    {
        $codigo = ($codigo >= 400 && $codigo < 600) ? $codigo : 500;
        if (!headers_sent()) {
            http_response_code($codigo);
        }

        $fichero = self::CONTROLLER_PATH . self::ERROR_CONTROLLER . '.php';
        if (is_file($fichero)) {
            require_once $fichero;
            $controller = new Errores();
            $controller->mostrar($mensaje, $codigo);
            return;
        }

        // Fallback si no existe el controlador de errores
        echo 'Error ' . $codigo . ': ' . e($mensaje);
    }
}
