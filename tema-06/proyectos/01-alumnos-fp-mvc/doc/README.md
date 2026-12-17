# Framework MVC casero (mvc-maquina_ia)

Versión revisada y mejorada del proyecto `tema-06/mvc-maquina`. Es un framework MVC mínimo en PHP 8 pensado para enseñar cómo funciona el patrón por dentro: un único punto de entrada, un enrutador, controladores, modelos con PDO y vistas con layout.

## Índice de la documentación

| Documento | Contenido |
|-----------|-----------|
| [01-arquitectura.md](01-arquitectura.md) | Estructura de carpetas, ciclo de vida de una petición y responsabilidad de cada pieza |
| [02-guia-de-uso.md](02-guia-de-uso.md) | Instalación y tutorial paso a paso para crear un módulo (controlador + modelo + vistas) |
| [03-referencia-api.md](03-referencia-api.md) | Referencia de clases, métodos y funciones auxiliares |
| [04-seguridad-y-errores.md](04-seguridad-y-errores.md) | Medidas de seguridad y gestión centralizada de errores |
| [05-revision-y-cambios.md](05-revision-y-cambios.md) | Problemas detectados en el proyecto original y correcciones aplicadas |

## Puesta en marcha rápida

1. Copiar la carpeta en `htdocs` (XAMPP) con Apache y `mod_rewrite` activos (`AllowOverride All`).
2. Abrir `http://localhost/.../mvc-maquina_ia/`. La URL base se detecta sola.
3. Si se usa base de datos, editar `config/config.php` (`DB`, `USER`, `PASSWORD`) e importar el script de `bd/`.

Requisitos: PHP 8.1 o superior.

## Rutas de ejemplo

| URL | Acción |
|-----|--------|
| `/` | `Main::render()` |
| `/alumno` | `Alumno::render()` (listado) |
| `/alumno/show/2` | `Alumno::show(2)` |
| `POST /alumno/delete/2` | `Alumno::delete(2)` |
| `/producto`, `/producto/show/1` | Ídem para productos |
| `/ayuda` | `Ayuda::render()` |
