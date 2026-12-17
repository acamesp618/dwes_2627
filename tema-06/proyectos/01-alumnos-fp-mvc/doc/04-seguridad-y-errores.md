# 4. Seguridad y gestión de errores

## Medidas de seguridad

| Riesgo | Medida |
|--------|--------|
| Path traversal / inclusión de ficheros arbitrarios | El nombre del controlador se valida con expresión regular antes de usarlo en `require` |
| Ejecución de métodos no previstos (`loadModel`, `__construct`...) | `App` sólo ejecuta métodos públicos declarados en el propio controlador (Reflection) |
| XSS | `e()` en todas las salidas de las vistas |
| CSRF por enlaces que borran | Las acciones destructivas exigen `POST` (`requireMethod`) |
| Inyección SQL | Consultas preparadas con `prepare()` / `execute()`, `EMULATE_PREPARES = false` |
| Acceso directo a código | `.htaccess` devuelve 403 en `config`, `libs`, `controllers`, `models`, `views`, `template`, `bd`, `doc`; además `Options -Indexes` |
| Fuga de información | Con `DEBUG = false` los errores internos no muestran detalles |
| Dependencias externas | Bootstrap se sirve en local y con versión estable |

Pendiente para aplicaciones reales (no incluido): token CSRF en formularios `POST`, autenticación/autorización, cabeceras de seguridad y regeneración del id de sesión al hacer login.

## Gestión de errores

`App::run()` envuelve todo el ciclo en un `try/catch`:

| Situación | Código HTTP |
|-----------|-------------|
| Controlador/acción/vista de recurso inexistente, parámetros inválidos | 404 |
| Método HTTP incorrecto | 405 |
| Excepción no controlada, fallo de conexión BD, vista inexistente | 500 |

Cualquier `HttpException` propia usa su código. El controlador `Errores` muestra la vista `views/error/index.php` con el código, un título y el detalle.

En desarrollo (`DEBUG = true`) también se muestran los errores de PHP; en producción poner `DEBUG = false`.
