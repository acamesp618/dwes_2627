# 1. Arquitectura

## Estructura de carpetas

```
mvc-maquina_ia/
├── .htaccess            Reescritura de URLs y bloqueo de carpetas internas
├── index.php            Front controller (único punto de entrada)
├── config/config.php    Constantes: URL, BD, DEBUG, controlador por defecto
├── libs/                Núcleo del framework
│   ├── autoload.php     Carga automática de clases
│   ├── helpers.php      Funciones auxiliares (e, url, asset, flash, redirect...)
│   ├── app.php          Enrutador / dispatcher
│   ├── controller.php   Clase base de controladores
│   ├── model.php        Clase base de modelos
│   ├── view.php         Motor de vistas con layout
│   ├── database.php     Conexión PDO perezosa (singleton)
│   └── httpexception.php  Excepción con código HTTP
├── controllers/         Un fichero por controlador: nombre.php
├── models/              Un fichero por modelo: nombre.model.php
├── views/               Vistas: views/<controlador>/<vista>.php
├── template/
│   ├── layouts/main.layout.php   Plantilla HTML común
│   └── partials/                 head, menu, mensaje, footer, javascript, cabecera
├── public/vendor/       Recursos estáticos (Bootstrap 5.2.3 local)
├── bd/                  Scripts SQL
└── doc/                 Esta documentación
```

## Ciclo de vida de una petición

```
Navegador  ->  .htaccess  ->  index.php?url=alumno/show/2
```

1. **`.htaccess`** envía a `index.php` toda URL que no sea un fichero real, guardando la ruta en `?url=`. Las carpetas internas (`libs`, `config`, `models`...) devuelven 403.
2. **`index.php`** define `ROOT`, carga la configuración, el autoload y los helpers, inicia la sesión y ejecuta `App::run()`.
3. **`App`** trocea la URL: `controlador / acción / parámetros...`
   - Sin controlador usa `DEFAULT_CONTROLLER` (`main`); sin acción usa `DEFAULT_METHOD` (`render`).
   - Valida el nombre, carga `controllers/<nombre>.php` e instancia la clase.
   - Llama a `loadModel()`, que instancia `<nombre>Model` si existe `models/<nombre>.model.php`.
   - Comprueba con Reflection que la acción es pública, propia del controlador y con el número de parámetros correcto. Convierte a `int` los parámetros declarados como `int`.
4. **El controlador** pide datos al modelo, los asigna a `$this->view` y llama a `$this->view->render('carpeta/vista')`.
5. **`View`** captura la vista en un buffer y la inserta en `main.layout.php`, que añade cabecera, menú, mensajes, pie y JavaScript.
6. Si algo falla en cualquier punto se lanza una `HttpException` (o cualquier excepción) y `App` la delega en `Errores::mostrar()` con el código HTTP adecuado.

## Responsabilidades

| Capa | Hace | No debe hacer |
|------|------|---------------|
| Modelo | Acceso a datos, reglas de negocio | Imprimir HTML, leer `$_GET/$_POST` |
| Vista | Mostrar datos (escapados con `e()`) | Consultar la BD, tomar decisiones de negocio |
| Controlador | Recibir la petición, coordinar modelo y vista, redirigir | Escribir SQL ni HTML |

## Convenciones de nombres

| Elemento | Fichero | Clase |
|----------|---------|-------|
| Controlador | `controllers/alumno.php` | `Alumno` |
| Modelo | `models/alumno.model.php` | `alumnoModel` |
| Vista | `views/alumno/index.php` | — |
| Partial | `template/partials/menu.partial.php` | — |

El controlador de errores es `error.php` / `Errores` (porque `Error` es una clase interna de PHP) y no es accesible desde la URL.
