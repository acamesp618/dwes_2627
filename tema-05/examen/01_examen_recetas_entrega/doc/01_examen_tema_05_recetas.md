# Examen Tema 05 — Recetas con `PDO`

## 1. Descripción del proyecto

Aplicación web en PHP 8 con arquitectura **MVC Light** y POO que usa **PDO** para gestionar las recetas de la base de datos `dwes_recetas`.

- Una receta pertenece a **una categoría** (relación 1:N).
- Una receta tiene **varios ingredientes** y un ingrediente puede estar en varias recetas (relación N:M, tabla intermedia `recetas_ingredientes`).

El proyecto entregado incluye **listar recetas** y **añadir receta**. El examen consiste en implementar **editar**, **mostrar** y **eliminar** (apartado 3).

### Instalación

1. Ejecutar `bd/recetas.sql` (crea la base de datos, tablas y datos iniciales).
2. Ejecutar `bd/usuario_restringido.sql` (usuario `user_dwes_recetas`, contraseña `123456`, con `SELECT, INSERT, UPDATE, DELETE`).
3. Copiar el proyecto en `htdocs` y abrir `index.php`.

### Estructura

```text
01_examen_recetas_entrega/
├── bd/
│   ├── recetas.sql
│   └── usuario_restringido.sql
├── class/
│   ├── Conexion.php
│   └── Receta.php
├── config/
│   └── configDB.php
├── doc/
│   └── 01_examen_tema_05_recetas.md
├── models/
│   └── RecetaModel.php
├── views/
│   ├── layouts/        (head.layout.php, js_bootstrap.php)
│   ├── partials/       (error, footer, header, menu, notify)
│   ├── error.view.php
│   ├── index.view.php
│   └── new.view.php
├── create.php
├── index.php
└── new.php
```

### Modelo de datos

```text
categorias (1) ───< recetas >───< recetas_ingredientes >───(N) ingredientes
```

| Tabla | Columnas |
|---|---|
| `categorias` | `id`, `nombre` |
| `ingredientes` | `id`, `nombre` |
| `recetas` | `id`, `titulo`, `descripcion` (nullable), `tiempo_minutos` (> 0), `raciones` (≥ 1), `dificultad` (`ENUM('facil','media','dificil')`), `categoria_id` |
| `recetas_ingredientes` | `receta_id`, `ingrediente_id` (PK compuesta) |

- `recetas_ingredientes.receta_id` tiene `ON DELETE CASCADE`.
- `recetas.categoria_id` e `ingredientes` en uso tienen `ON DELETE RESTRICT`.

### Clases base

- **`config/configDB.php`**: constantes `DB_HOST`, `DB_NAME`, `DB_USER`, `DB_PASS`, `DB_CHARSET`, `DB_PORT`.
- **`class/Conexion.php`**: crea el `PDO` con `ERRMODE_EXCEPTION`, `FETCH_ASSOC` y `EMULATE_PREPARES = false`. `getConexion(): PDO` entrega la conexión. Si falla lanza `RuntimeException`. Se cierra con `$db = null`.
- **`class/Receta.php`**: entidad con propiedades públicas `id`, `titulo`, `descripcion`, `tiempo_minutos`, `raciones`, `dificultad`, `categoria_id`. **No** contiene los ingredientes (se manejan como array de ids).
- **`models/RecetaModel.php`**: todo el acceso a datos. Constante `RecetaModel::DIFICULTADES` (`['facil' => 'Fácil', 'media' => 'Media', 'dificil' => 'Difícil']`).
- **`views/error.view.php`**: vista a la que se desvía en el `catch (Exception $e)` de los controladores.

### Patrón común de los controladores

1. `require_once` de `config/configDB.php`, `class/Conexion.php`, `class/Receta.php`, `models/RecetaModel.php`.
2. Recoger datos de `$_GET` / `$_POST`.
3. `try`: `new Conexion()`, `new RecetaModel($db->getConexion())`, ejecutar la operación y cargar la vista.
4. `catch (Exception $e)`: cargar `views/error.view.php`.
5. `finally`: `$db = null`.

Los controladores que modifican datos (`create`, `update`, `delete`) definen `$notify` (éxito) o `$error`, vuelven a obtener `$recetas = $recetaModel->obtenerRecetas()` y cargan `views/index.view.php`. Los parciales `notify.partial.php` y `error.partial.php` pintan esas variables.

---

## 2. Funcionalidades ya implementadas

### 2.1. Listar recetas (`index.php`)

- **Modelo**
  - `sqlListado(): string` (privado): `SELECT` base con `INNER JOIN` a `categorias` y una subconsulta con `GROUP_CONCAT` que devuelve los ingredientes en una sola cadena. Una fila por receta (`ingredientes` es `NULL` si no tiene).
  - `obtenerRecetas(): PDOStatement`: `sqlListado()` + `ORDER BY recetas.id ASC`, con `query()`. El modo `FETCH_OBJ` se fija **antes** de `query()`.
- **Controlador `index.php`**: obtiene `$recetas` y carga `views/index.view.php`.
- **Vista `index.view.php`**: tabla con `foreach ($recetas as $receta)`, total con `$recetas->rowCount()`, textos escapados con `htmlspecialchars()` y dificultad traducida con `RecetaModel::DIFICULTADES`. Cada fila tiene tres botones que ya apuntan a los controladores que debes crear:
  - Editar → `edit.php?id=<id>`
  - Eliminar → `delete.php?id=<id>` (con `confirm()`)
  - Mostrar → `show.php?id=<id>`

### 2.2. Añadir receta (`new.php` y `create.php`)

- **Modelo**
  - `obtenerCategorias(): array` → `[id => categoria]` (`FETCH_KEY_PAIR`).
  - `obtenerIngredientes(): array` → `[id => ingrediente]` (`FETCH_KEY_PAIR`).
  - `insertarIngredientes(int $receta_id, array $ingredientes): void` (privado): prepara una vez el `INSERT` en `recetas_ingredientes` y lo ejecuta por cada ingrediente (`bindParam` + `array_unique`). **Reutilízalo en la edición.**
  - `createReceta(Receta $receta, array $ingredientes): bool`: **transacción**.
- **Transacción** (todo o nada):

  ```php
  try {
      $this->conexion->beginTransaction();

      // INSERT en recetas con sentencia preparada y bindValue()
      $stmt->execute();

      $receta_id = (int) $this->conexion->lastInsertId();
      $this->insertarIngredientes($receta_id, $ingredientes);

      $this->conexion->commit();
      return true;

  } catch (PDOException $e) {
      if ($this->conexion->inTransaction()) {
          $this->conexion->rollBack();
      }
      throw new RuntimeException('Error al añadir nueva receta: ' . $e->getMessage(), (int) $e->getCode(), $e);
  }
  ```

  | Método | Función |
  |---|---|
  | `beginTransaction()` | Inicia la transacción (cambios provisionales). |
  | `lastInsertId()` | `id` generado por el último `INSERT`. |
  | `commit()` | Confirma los cambios. |
  | `rollBack()` | Deshace los cambios. |
  | `inTransaction()` | Indica si hay transacción activa. |

- **Controlador `new.php`**: obtiene categorías, ingredientes y `RecetaModel::DIFICULTADES`, crea una `Receta` vacía y carga `views/new.view.php`.
- **Controlador `create.php`**: recoge `$_POST` (`titulo`, `descripcion`, `tiempo_minutos`, `raciones`, `dificultad`, `categoria_id`, `ingredientes` que será `[]` si no se marca ninguno), crea `new Receta(null, ...)`, llama a `createReceta()`, define `$notify`/`$error`, recarga `$recetas` y carga `views/index.view.php`.
- **Vista `new.view.php`**: formulario `POST` a `create.php` con:
  - `titulo`, `descripcion`, `tiempo_minutos`, `raciones`;
  - desplegables Bootstrap (`combobox-toggle`) para dificultad (`data-bs-name="dificultad"`) y categoría (`data-bs-name="categoria_id"`), con un `menu-item` por opción;
  - un checkbox por ingrediente (`name="ingredientes[]"`).

---

## 3. Examen: funcionalidades a desarrollar

Debes completar el proyecto siguiendo la misma estructura y patrón de controladores. Usa **sentencias preparadas**, **transacciones** donde se modifique más de una tabla, `htmlspecialchars()` al imprimir datos y `declare(strict_types=1)`. En caso de error, el modelo lanza `RuntimeException` y el controlador muestra `views/error.view.php`.

### 3.1. Editar receta

**Controladores a crear**

- `edit.php`: recibe `id` por `GET`. Obtiene la receta, las categorías, los ingredientes y los ids de los ingredientes de la receta. Si la receta no existe lanza `Exception`. Carga `views/edit.view.php`.
- `update.php`: recibe `id` por `GET` y los datos por `POST` (incluido `ingredientes`). Actualiza la receta, define `$notify` o `$error` y muestra el listado.

**Métodos a incluir en `RecetaModel`**

| Método | Descripción |
|---|---|
| `readReceta(int $id): ?Receta` | Devuelve la receta como objeto `Receta` (`FETCH_CLASS`) o `null` si no existe. |
| `obtenerIngredientesReceta(int $id): array` | Devuelve el array de **ids** de los ingredientes de la receta. |
| `updateReceta(Receta $receta, int $id, array $ingredientes): bool` | En **transacción**: actualiza la receta, borra sus ingredientes anteriores y los vuelve a insertar. |

**Vista a crear**: `views/edit.view.php`

- Formulario `POST` a `update.php?id=<id>` con el mismo aspecto que `new.view.php`.
- Campo `id` en solo lectura y resto de campos **precargados** con los datos de la receta.
- Dificultad y categoría **preseleccionadas** en los desplegables (`data-bs-value` en el botón, el texto actual en `combobox-value` y la clase `active` en el `menu-item` seleccionado).
- Checkboxes de ingredientes **marcados** (`checked`) según los de la receta.
- Botones: Cancelar, Restablecer y Actualizar Receta.

### 3.2. Mostrar receta

**Controlador a crear**

- `show.php`: recibe `id` por `GET`, obtiene la receta (si no existe lanza `Exception`) y carga `views/show.view.php`.

**Método a incluir en `RecetaModel`**

| Método | Descripción |
|---|---|
| `showReceta(int $id): ?object` | Devuelve el detalle (con categoría e ingredientes) como `stdClass` o `null` si no existe. Reutiliza `sqlListado()`. |

**Vista a crear**: `views/show.view.php`

- Muestra id, título, descripción, categoría, ingredientes, tiempo, raciones y dificultad (con tilde) en controles **solo lectura** (`disabled`).
- Un único botón **Volver** a `index.php`.

### 3.3. Eliminar receta

**Controlador a crear**

- `delete.php`: recibe `id` por `GET`, elimina la receta, define `$notify = 'Receta eliminada correctamente'` (o `$error` si el id no existía), recarga `$recetas` y carga `views/index.view.php`.

**Método a incluir en `RecetaModel`**

| Método | Descripción |
|---|---|
| `deleteReceta(int $id): bool` | En **transacción**: borra primero las filas de `recetas_ingredientes` y después la receta. Devuelve `true` si se eliminó alguna fila (`rowCount() > 0`). |

**Vista**: no hay que crear ninguna; se reutiliza `views/index.view.php` (la confirmación `confirm()` ya está en el botón).

---

## 4. Resumen

| Funcionalidad | Controladores | Métodos en `RecetaModel` | Vista | Estado |
|---|---|---|---|---|
| Listar | `index.php` | `obtenerRecetas()`, `sqlListado()` | `index.view.php` | Hecho |
| Añadir | `new.php`, `create.php` | `obtenerCategorias()`, `obtenerIngredientes()`, `createReceta()`, `insertarIngredientes()` | `new.view.php` | Hecho |
| Editar | `edit.php`, `update.php` | `readReceta()`, `obtenerIngredientesReceta()`, `updateReceta()` | `edit.view.php` | **A realizar** |
| Mostrar | `show.php` | `showReceta()` | `show.view.php` | **A realizar** |
| Eliminar | `delete.php` | `deleteReceta()` | `index.view.php` | **A realizar** |
