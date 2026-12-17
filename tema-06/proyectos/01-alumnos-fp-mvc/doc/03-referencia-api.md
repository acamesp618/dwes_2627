# 3. Referencia de la API

## `App` (libs/app.php)

| Miembro | Descripción |
|---------|-------------|
| `run(): void` | Procesa la petición y captura cualquier excepción |
| `App::$controladorActual` | Nombre del controlador en ejecución (usado por `es_activo()`) |

Reglas de enrutado:

- Controlador: `^[a-z][a-z0-9_]*$` (en minúsculas), debe existir el fichero y la clase debe heredar de `Controller`. `error` no es enrutable.
- Acción: debe ser `public`, no estática, declarada en el controlador (no en `Controller`).
- Parámetros: se pasan en orden; su número debe estar entre los obligatorios y el total declarado. Los declarados `int` se validan y convierten. Si no cumplen: 404.

## `Controller` (libs/controller.php)

| Miembro | Descripción |
|---------|-------------|
| `$view` | Instancia de `View` |
| `$model` | Modelo asociado o `null` si no existe |
| `loadModel(string $nombre)` | Carga `models/<nombre>.model.php` |
| `requireMethod(string $metodo)` | Lanza `HttpException` 405 si el método HTTP no coincide |

## `Model` (libs/model.php)

| Miembro | Descripción |
|---------|-------------|
| `db(): PDO` | Devuelve la conexión PDO (se abre al primer uso) |

## `Database` (libs/database.php)

| Miembro | Descripción |
|---------|-------------|
| `Database::getInstance()` | Singleton |
| `connect(): PDO` | PDO con `ERRMODE_EXCEPTION`, `FETCH_ASSOC`, prepares reales y charset `CHARSET` |

## `View` (libs/view.php)

| Miembro | Descripción |
|---------|-------------|
| `$view->clave = valor` | Define un dato para la vista (accesible como `$clave` o `$this->clave`) |
| `render(string $vista, array $datos = [])` | Renderiza `views/<vista>.php` dentro del layout |
| `partial(string $nombre)` | Incluye `template/partials/<nombre>.partial.php` |

Datos reservados por convención: `titulo` (título de la página), `mensaje`, `error`.

## `HttpException` (libs/httpexception.php)

`new HttpException(string $mensaje, int $codigo = 500)`. El código es el estado HTTP enviado.

## Helpers (libs/helpers.php)

| Función | Descripción |
|---------|-------------|
| `e($valor)` | Escapa HTML (usar en toda salida de datos) |
| `url($ruta)` | URL absoluta de la aplicación |
| `asset($ruta)` | URL de un recurso en `public/` |
| `es_activo($controlador)` | `true` si es el controlador actual |
| `flash($tipo, $texto)` | Guarda un mensaje para la siguiente petición |
| `flash_pull()` | Recupera y borra los mensajes (lo usa el partial `mensaje`) |
| `redirect($ruta)` | Redirige y termina la ejecución |

## Autoload (libs/autoload.php)

Resuelve `Clase` → `libs/clase.php` y `claseModel` → `models/clase.model.php`. Los controladores los carga `App` tras validar su nombre.
