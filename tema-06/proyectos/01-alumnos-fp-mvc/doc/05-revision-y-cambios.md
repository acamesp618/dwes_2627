# 5. Revisión del proyecto original y cambios

Proyecto original: `tema-06/mvc-maquina`. Nuevo proyecto: `tema-06/mvc-maquina_ia`.

## Errores corregidos

| # | Problema en el original | Corrección |
|---|-------------------------|-----------|
| 1 | `config.php` apuntaba a una URL de otro curso y se cargaba después de `App` | URL calculada automáticamente; la configuración se carga primero |
| 2 | `libs/app33.php` duplicaba la clase `App` (código muerto) | Eliminado |
| 3 | `App` pasaba los parámetros de forma distinta que `app33`, y los controladores esperaban `$param[0]` | Los parámetros se pasan como argumentos normales (`show(int $id)`) |
| 4 | Se podía ejecutar cualquier método público (incluido `loadModel`) y el nombre del controlador iba sin validar a `require` | Validación por regex y Reflection |
| 5 | `Errores` sólo se creaba con el mensaje y sin código HTTP | Códigos 404/405/500 y página de error homogénea |
| 6 | `views/ayuda/index.php` incluía ficheros que no existen (`template/partials/head.php`...) | Reescrita con el layout |
| 7 | Las vistas repetían el HTML completo (head, menú, pie...) | Layout único `main.layout.php`; las vistas sólo tienen su contenido |
| 8 | `mensaje.partial.php` usaba clases de Bootstrap 4 y no escapaba | Bootstrap 5 y `e()` |
| 9 | `error.partial.php` y `mensaje.partial.php` no estaban integrados | Unificados en `mensaje.partial.php` (flash, `mensaje`, `error`) |
| 10 | Se cargaba «Bootstrap 6.0.0-alpha.1» por CDN (versión inexistente) con hashes `integrity` no válidos; el proyecto ya tenía Bootstrap local | Bootstrap 5.2.3 local |
| 11 | `database.php` ignoraba `CHARSET`, forzaba `SET NAMES 'utf8'`, imprimía el error con `print_r` y devolvía `null` | DSN con charset, excepciones, singleton |
| 12 | Los modelos creaban `new Database()` (y `Model` también), con la propiedad `$db` redeclarada como `private` | Conexión perezosa en `Model::db()` |
| 13 | `producto.model.php` hacía `echo` en el constructor (rompía cabeceras) | Eliminado |
| 14 | Controladores con `echo` + `exit()` y borrado por GET | Acciones que renderizan o redirigen; borrado sólo por POST |
| 15 | Propiedades dinámicas (`$this->view`, `$this->model`) obsoletas desde PHP 8.2 | Propiedades declaradas con tipo |
| 16 | `<?php require_once` de partials: una segunda inclusión no se mostraba | `View::partial()` con `require` |
| 17 | Menú con enlaces `#` y sin opción activa | Enlaces reales con `url()` y `es_activo()` |
| 18 | `cabecera.partial.php` con `hgroup`/`jumbotron` (Bootstrap 4) y `footer` duplicado el comentario | Simplificado |
| 19 | Referencias a `include` relativos (`template/...`) dependientes del directorio de trabajo | Rutas absolutas con `ROOT` |
| 20 | `.htaccess` dejaba servir directamente `config.php`, `libs/*.php`... | Bloqueo de carpetas internas y `-Indexes` |

## Mejoras añadidas

- Autoload de clases y modelos.
- Helpers `e`, `url`, `asset`, `flash`, `redirect`, `es_activo`.
- Conversión automática de parámetros `int` y comprobación de su número.
- `HttpException` y gestión centralizada de errores con modo `DEBUG`.
- Mensajes flash con patrón Post/Redirect/Get.
- Modelos de ejemplo con datos en memoria y vistas de listado/detalle funcionando sin base de datos.
- `declare(strict_types=1)` y tipado en el núcleo.
- Documentación completa en `doc/`.

## Cambios de convención respecto al original

| Antes | Ahora |
|-------|-------|
| `$this->view->render('alumno/index')` mostraba la página completa | Igual, pero la vista es sólo el fragmento y se envuelve en el layout |
| `function delete($param = [])` con `$param[0]` | `function delete(int $id)` |
| Partials incluidos con `require_once("template/partials/x.partial.php")` | `$this->partial('x')` |
| `template/layouts/head.layout.php` y `javascript.layout.php` | `template/partials/head.partial.php` y `javascript.partial.php` |
| `bootstrap-5.1.1-dist`, zips y SVG de iconos en `public/` | Sólo `public/vendor/bootstrap-5.2.3`; iconos por CDN |

## Pruebas realizadas

Simulando peticiones por línea de comandos se verificó: `/`, `/alumno`, `/producto`, `/ayuda` (200); `show/2` (200); `show/99` y `show/abc` (404); `delete` por GET (405); acción heredada `loadModel` y controlador `error` (404); intento de path traversal (404); y que todos los ficheros PHP pasan `php -l`. No se probó con Apache real (reescritura de `.htaccess`).
