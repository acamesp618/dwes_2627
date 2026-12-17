# 2. Guía de uso

## Instalación

1. Colocar el proyecto en `C:\xampp\htdocs\...\mvc-maquina_ia`.
2. Activar `mod_rewrite` en Apache y permitir `.htaccess` (`AllowOverride All`).
3. (Opcional) Importar `bd/Gesbank.sql` y ajustar `config/config.php`.
4. Navegar a la carpeta del proyecto. No hace falta configurar la URL base.

## Crear un módulo nuevo: ejemplo «curso»

### 1. Modelo — `models/curso.model.php`

```php
<?php
class cursoModel extends Model
{
    public function listar(): array
    {
        return $this->db()->query('SELECT id, nombre FROM cursos')->fetchAll();
    }

    public function obtener(int $id): ?array
    {
        $st = $this->db()->prepare('SELECT * FROM cursos WHERE id = :id');
        $st->execute([':id' => $id]);
        return $st->fetch() ?: null;
    }
}
```

Usa siempre consultas preparadas. La conexión sólo se abre la primera vez que se llama a `$this->db()`.

### 2. Controlador — `controllers/curso.php`

```php
<?php
class Curso extends Controller
{
    public function render(): void              // GET /curso
    {
        $this->view->titulo = 'Cursos';
        $this->view->cursos = $this->model->listar();
        $this->view->render('curso/index');
    }

    public function show(int $id): void         // GET /curso/show/3
    {
        $curso = $this->model->obtener($id);
        if ($curso === null) {
            throw new HttpException('Curso no encontrado.', 404);
        }
        $this->view->curso = $curso;
        $this->view->render('curso/show');
    }
}
```

### 3. Vista — `views/curso/index.php`

Sólo el contenido; el layout añade el resto. Los datos están disponibles como variables.

```php
<ul>
<?php foreach ($cursos as $c): ?>
    <li><a href="<?= url('curso/show/' . (int) $c['id']) ?>"><?= e($c['nombre']) ?></a></li>
<?php endforeach; ?>
</ul>
```

### 4. Menú

Añadir una entrada en el array `$opciones` de `template/partials/menu.partial.php`: `'curso' => ['Cursos', 'curso']`.

## Receta: operaciones que modifican datos

Las acciones que crean, modifican o borran deben aceptar sólo `POST`, y terminar redirigiendo (patrón Post/Redirect/Get):

```php
public function delete(int $id): void
{
    $this->requireMethod('POST');        // otro método -> 405
    $this->model->eliminar($id);
    flash('success', 'Curso eliminado.');
    redirect('curso');
}
```

En la vista, un formulario:

```html
<form method="post" action="<?= url('curso/delete/' . (int) $c['id']) ?>">
    <button type="submit">Eliminar</button>
</form>
```

## Mensajes al usuario

| Mecanismo | Uso |
|-----------|-----|
| `flash('success', 'texto')` | Mensaje que sobrevive a una redirección (tipos: `success`, `danger`, `warning`, `info`) |
| `$this->view->mensaje = '...'` | Aviso informativo en la petición actual |
| `$this->view->error = '...'` | Aviso de error en la petición actual |

## Errores

Para provocar una página de error desde un controlador o modelo:

```php
throw new HttpException('Mensaje', 404);
```

## Configuración (`config/config.php`)

| Constante | Descripción |
|-----------|-------------|
| `DEBUG` | `true` en desarrollo (detalle de errores); `false` en producción |
| `URL` | Calculada automáticamente |
| `HOST`, `DB`, `USER`, `PASSWORD`, `CHARSET` | Conexión a MySQL |
| `DEFAULT_CONTROLLER`, `DEFAULT_METHOD` | Ruta por defecto |
| `APP_NAME` | Nombre mostrado en menú y título |
