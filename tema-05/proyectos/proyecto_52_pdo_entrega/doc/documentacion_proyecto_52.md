# Proyecto 5.2 — CRUD Tabla Productos y Etiquetas (`dwes_tienda_pdo`) con `PDO`

## 1. Descripción General

Aplicación web desarrollada en PHP 8 bajo arquitectura **MVC Light** y Programación Orientada a Objetos que utiliza la extensión **`PDO`** (clases `PDO`, `PDOStatement` y `PDOException`) para gestionar los productos de la base de datos `dwes_tienda_pdo`.

Respecto al proyecto 5.1 (`mysqli`) hay dos novedades:

1. El acceso a datos se hace con **PDO**.
2. Un producto, además de una categoría, puede tener **varias etiquetas** (relación N:M), lo que obliga a usar **transacciones** al añadir (y, en las partes pendientes, al editar) un producto.

### Estructura actual del proyecto

```text
proyecto_52_pdo_entrega/
├── bd/
│   ├── dwes_tienda_pdo.sql
│   ├── productos_con_etiquetas.sql
│   └── user_dwes_tienda.sql
├── class/
│   ├── Conexion.php
│   └── Producto.php
├── config/
│   └── configDB.php
├── doc/
│   └── documentacion_proyecto_52.md
├── models/
│   └── ProductoModel.php
├── views/
│   ├── layouts/
│   │   ├── head.layout.php
│   │   └── js_bootstrap.php
│   ├── partials/
│   │   ├── error.partial.php
│   │   ├── footer.partial.php
│   │   ├── header.partial.php
│   │   ├── menu.partial.php
│   │   └── notify.partial.php
│   ├── error.view.php
│   ├── index.view.php
│   └── new.view.php
├── create.php
├── index.php
└── new.php
```

Los ficheros `edit.php`, `update.php`, `show.php`, `delete.php`, `order.php` y `filter.php`, y las vistas `edit.view.php` y `show.view.php`, **los desarrolla el alumnado** (apartado 3).

### Base de datos (`bd/`)

- **`dwes_tienda_pdo.sql`**: crea la base de datos `dwes_tienda_pdo` (`utf8mb4`, `utf8mb4_unicode_ci`), todas las tablas con motor **InnoDB** (necesario para transacciones y claves foráneas) y los datos iniciales.
- **`user_dwes_tienda.sql`**: crea el usuario `user_dwes_pdo` con privilegios restringidos `SELECT, INSERT, UPDATE, DELETE` sobre `dwes_tienda_pdo`.
- **`productos_con_etiquetas.sql`**: consulta con la que se listan los productos junto con sus etiquetas (la misma que usa `obtenerProductos()`).

#### Cambios respecto al proyecto anterior

| Aspecto | Proyecto 5.1 | Proyecto 5.2 |
|---|---|---|
| Base de datos | `dwes_tienda` | **`dwes_tienda_pdo`** |
| Usuario | `user_dwes_tienda` | **`user_dwes_pdo`** |
| Tablas nuevas | — | **`etiquetas`** y **`productos_etiquetas`** |
| Extensión | `mysqli` | **`PDO`** |

#### Modelo de datos

```text
categorias (1) ───< productos >───< productos_etiquetas >───(N) etiquetas
```

- **`categorias`** (`id`, `nombre`): un producto tiene **una sola** categoría.
- **`etiquetas`** (`id`, `nombre`): datos iniciales `oferta`, `nuevo`, `destacado`.
- **`productos`** (`id`, `nombre`, `descripcion`, `precio`, `stock`, `categoria_id`, `create_up`, `update_up`).
- **`productos_etiquetas`** (`producto_id`, `etiqueta_id`): **tabla intermedia** de la relación N:M, ya que un producto puede tener varias etiquetas y una etiqueta puede estar en varios productos.
  - Clave primaria compuesta `(producto_id, etiqueta_id)`: impide repetir la misma etiqueta en un producto.
  - `producto_id` → `productos(id)` con **`ON DELETE CASCADE`**: al borrar un producto se borran automáticamente sus filas de la tabla intermedia.
  - `etiqueta_id` → `etiquetas(id)` con **`ON DELETE RESTRICT`**: no se puede borrar una etiqueta en uso.
- Otras tablas (`usuarios`, `pedidos`, `linea_pedido`): se usan en proyectos posteriores. `linea_pedido.producto_id` tiene `ON DELETE RESTRICT`, así que no se puede borrar un producto que esté en un pedido.

### Clases base y configuración

- **`config/configDB.php`**: define las constantes `DB_HOST`, `DB_NAME` (`dwes_tienda_pdo`), `DB_USER` (`user_dwes_pdo`), `DB_PASS`, `DB_CHARSET` (`utf8mb4`) y `DB_PORT`.
- **`class/Conexion.php`**: abre la conexión con `new PDO($dsn, $usuario, $password, $opciones)`.
  - El **DSN** es `mysql:host=...;dbname=...;charset=...;port=...`.
  - Opciones:
    - `ATTR_ERRMODE => ERRMODE_EXCEPTION`: los errores SQL lanzan `PDOException`.
    - `ATTR_DEFAULT_FETCH_MODE => FETCH_ASSOC`: modo de lectura por defecto.
    - `ATTR_EMULATE_PREPARES => false`: sentencias preparadas reales del servidor.
  - Si falla la conexión captura la `PDOException` y lanza una `RuntimeException('No se pudo conectar con la base de datos.')` conservando la original como causa (`previous`).
  - `getConexion(): PDO` entrega el objeto PDO al modelo. La conexión se cierra asignando `$db = null` en el `finally` de los controladores.
- **`class/Producto.php`**: entidad sin encapsulamiento (`id`, `nombre`, `descripcion`, `precio`, `stock`, `categoria_id`). Su constructor usa el operador `??` para conservar los valores si el objeto ya fue hidratado por PDO (`FETCH_CLASS`). No incluye las etiquetas, que se gestionan como un array de ids aparte.
- **`views/error.view.php`**: vista a la que desvían los controladores en el bloque `catch (Exception $e)`, mostrando los detalles de la excepción.

### Clases PDO utilizadas

| Clase | Uso |
|---|---|
| `PDO` | Conexión, `query()`, `prepare()`, `setAttribute()`, `lastInsertId()` y transacciones (`beginTransaction()`, `commit()`, `rollBack()`, `inTransaction()`). |
| `PDOStatement` | `bindValue()`, `bindParam()`, `execute()`, `fetch()`, `fetchAll()`, `rowCount()`. |
| `PDOException` | Error de conexión o SQL; el modelo la captura y la relanza como `RuntimeException`/`Exception`. |

---

## 2. Funcionalidades Implementadas

### 2.1. Listar Productos

Muestra en una tabla HTML todos los productos con su **categoría**, sus **etiquetas** y el total de registros.

- **Modelo (`ProductoModel::obtenerProductos(): PDOStatement`)**:
  Ejecuta con `query()` (no hay datos externos) un `SELECT` con `INNER JOIN` sobre `categorias` y una **subconsulta** con `GROUP_CONCAT` que reúne todas las etiquetas del producto en una sola cadena (`'nuevo, oferta'`). Así se obtiene **una fila por producto** sin duplicados.
  ```php
  $sql = "
      SELECT
          productos.id, productos.nombre, productos.descripcion,
          categorias.nombre AS categoria,
          productos.stock, productos.precio,
          (
              SELECT GROUP_CONCAT(DISTINCT etiquetas.nombre ORDER BY etiquetas.nombre SEPARATOR ', ')
              FROM productos_etiquetas
              INNER JOIN etiquetas ON productos_etiquetas.etiqueta_id = etiquetas.id
              WHERE productos_etiquetas.producto_id = productos.id
          ) AS etiquetas
      FROM productos
      INNER JOIN categorias ON productos.categoria_id = categorias.id
      ORDER BY productos.id ASC
  ";
  $this->conexion->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_OBJ);
  return $this->conexion->query($sql);
  ```
  - El modo de fetch `FETCH_OBJ` se fija **antes** de `query()`, porque el `PDOStatement` hereda el modo en el momento de crearse. Cada fila llega como objeto `stdClass`.
  - Un producto sin etiquetas devuelve `NULL` en `etiquetas`.
  - Si falla, captura `PDOException` y lanza `RuntimeException`.
- **Controlador (`index.php`)**:
  Abre la conexión (`new Conexion()`), instancia `ProductoModel` pasándole `$db->getConexion()`, obtiene `$productos` y carga `views/index.view.php` dentro de un bloque `try-catch-finally`.
- **Vista (`views/index.view.php`)**:
  Recorre `$productos` con `foreach` y muestra el total con `$productos->rowCount()`. Las etiquetas se escapan con `htmlspecialchars()`. Cada fila incluye los botones **Editar** (`edit.php?id=`), **Eliminar** (`delete.php?id=`, con `confirm()`) y **Mostrar** (`show.php?id=`).

---

### 2.2. Añadir Nuevo Producto (con etiquetas y transacción)

Permite dar de alta un producto mediante un formulario con un desplegable de categorías y un grupo de *checkboxes* con las etiquetas.

- **Modelo (`ProductoModel`)**:
  - `obtenerCategorias(): array` → con `FETCH_KEY_PAIR` devuelve `[id => categoria]`, útil para el desplegable.
  - `obtenerEtiquetas(): array` → con `FETCH_KEY_PAIR` devuelve `[id => etiqueta]`, útil para los checkboxes.
  - `createProducto(Producto $producto, array $etiquetas): bool` → inserta el producto **y** sus etiquetas dentro de **una única transacción**.

#### ¿Por qué una transacción?

Añadir un producto exige **varios `INSERT` dependientes**:

1. Un `INSERT` en `productos` (genera un `id` autoincremental).
2. Un `INSERT` en `productos_etiquetas` **por cada etiqueta marcada**, usando ese `id`.

Si algo falla en el paso 2 (por ejemplo, una etiqueta inexistente), sin transacción quedaría un producto guardado con sus etiquetas incompletas. Con transacción se cumple la **atomicidad**: o se guarda todo, o no se guarda nada.

| Método PDO | Función |
|---|---|
| `beginTransaction()` | Desactiva el *autocommit*; los cambios son provisionales. |
| `lastInsertId()` | Devuelve el `id` generado por el último `INSERT`. |
| `commit()` | Confirma definitivamente todos los cambios. |
| `rollBack()` | Deshace todos los cambios desde `beginTransaction()`. |
| `inTransaction()` | Indica si hay una transacción activa. |

```php
try {
    $this->conexion->beginTransaction();                          // 1. Inicio

    $stmt = $this->conexion->prepare('
        INSERT INTO productos (nombre, descripcion, precio, stock, categoria_id)
        VALUES (:nombre, :descripcion, :precio, :stock, :categoria_id)
    ');
    $stmt->bindValue(':nombre', $producto->nombre, PDO::PARAM_STR);
    $stmt->bindValue(':descripcion', $producto->descripcion, PDO::PARAM_STR);
    $stmt->bindValue(':precio', $producto->precio, PDO::PARAM_STR);
    $stmt->bindValue(':stock', $producto->stock, PDO::PARAM_INT);
    $stmt->bindValue(':categoria_id', $producto->categoria_id, PDO::PARAM_INT);
    $stmt->execute();                                             // 2. INSERT producto

    $producto_id = (int) $this->conexion->lastInsertId();         // 3. id generado

    $stmt_etiqueta = $this->conexion->prepare('
        INSERT INTO productos_etiquetas (producto_id, etiqueta_id)
        VALUES (:producto_id, :etiqueta_id)
    ');
    $stmt_etiqueta->bindParam(':producto_id', $producto_id, PDO::PARAM_INT);
    $etiqueta_id_param = 0;
    $stmt_etiqueta->bindParam(':etiqueta_id', $etiqueta_id_param, PDO::PARAM_INT);

    foreach ($etiquetas as $etiqueta_id) {                        // 4. N INSERT etiquetas
        $etiqueta_id_param = (int) $etiqueta_id;
        $stmt_etiqueta->execute();
    }

    $this->conexion->commit();                                    // 5. Todo correcto
    return true;

} catch (PDOException $e) {
    if ($this->conexion->inTransaction()) {
        $this->conexion->rollBack();                              // 6. Error: se deshace todo
    }
    throw new RuntimeException('Error al añadir nuevo producto: ' . $e->getMessage(), (int) $e->getCode(), $e);
}
```

Puntos a destacar:
- **`bindValue()`** vincula el valor en ese momento. **`bindParam()`** vincula la **referencia** a la variable y lee su valor en cada `execute()`: la sentencia se prepara una vez y se ejecuta N veces cambiando solo `$etiqueta_id_param`.
- El `precio` se envía como `PARAM_STR` porque PDO no tiene tipo decimal.
- Los marcadores con nombre (`:nombre`) separan la SQL de los datos y previenen la **inyección SQL**.
- Si la `PDOException` no es capturada para hacer `rollBack()`, la transacción quedaría abierta.

```text
beginTransaction
      │
INSERT productos ──► lastInsertId()
      │
INSERT productos_etiquetas (×N)
      │
  ¿error? ── no ──► commit()    (producto + etiquetas)
      │
     sí ───────────► rollBack()  (no se guarda nada) + RuntimeException
```

- **Controladores**:
  1. **`new.php`**: obtiene `obtenerCategorias()` y `obtenerEtiquetas()`, instancia un `Producto` vacío y carga `views/new.view.php`.
  2. **`create.php`**: recoge los datos de `$_POST` (incluido el array `etiquetas`, que será `[]` si no se marca ninguna), instancia el `Producto`, ejecuta `createProducto($producto, $etiquetas)`, define `$notify` o `$error`, vuelve a obtener `$productos` y carga `views/index.view.php`. Las excepciones se desvían a `views/error.view.php`.
- **Vista (`views/new.view.php`)**:
  Formulario `POST` con acción `create.php`:
  - campos `nombre`, `descripcion`, `stock` y `precio`;
  - selector de categorías generado con `foreach ($categorias as $id => $categoria)` (campo `categoria_id`);
  - un checkbox por etiqueta con `name="etiquetas[]"` y `value="<id>"`, que PHP recibe como array.

---

## 3. Funcionalidades Pendientes (A realizar por el alumnado)

Para todas las funcionalidades siguientes se debe mantener:

- La estructura **`try-catch-finally`** de los controladores existentes (cerrar la conexión con `$db = null` en el `finally`) y desviar cualquier excepción a `views/error.view.php`.
- En el modelo, capturar `PDOException` y relanzarla como `RuntimeException` con un mensaje descriptivo.
- **Sentencias preparadas** (`prepare` + `bindValue` + `execute`) para cualquier dato que venga del usuario.
- Tras cada operación, volver a cargar `$productos = $productoModel->obtenerProductos()` y mostrar `views/index.view.php` con `$notify` o `$error`.

### 3.1. Editar Producto (`edit.php` y `update.php`)

Permite modificar un producto existente, **incluidas sus etiquetas**, desde el icono del lápiz de la tabla.

#### Tareas a realizar:
1. **Modelo (`models/ProductoModel.php`)**:
   - `readProducto(int $id): ?Producto`: sentencia preparada que devuelve el producto como instancia de `Producto` (o `false`/`null` si no existe):
     ```php
     $stmt = $this->conexion->prepare('
         SELECT id, nombre, descripcion, precio, stock, categoria_id
         FROM productos WHERE id = :id LIMIT 1
     ');
     $stmt->bindValue(':id', $id, PDO::PARAM_INT);
     $stmt->execute();
     $stmt->setFetchMode(PDO::FETCH_CLASS, 'Producto');
     return $stmt->fetch();
     ```
   - `obtenerEtiquetasProducto(int $id): array`: devuelve los **ids** de las etiquetas del producto, para marcar los checkboxes en el formulario:
     ```php
     SELECT etiqueta_id FROM productos_etiquetas WHERE producto_id = :id
     // fetchAll(PDO::FETCH_COLUMN)
     ```
   - `updateProducto(Producto $producto, int $id, array $etiquetas): bool`: **debe ser una transacción**, igual que `createProducto()`:
     1. `beginTransaction()`
     2. `UPDATE productos SET nombre = :nombre, descripcion = :descripcion, precio = :precio, stock = :stock, categoria_id = :categoria_id, update_up = CURRENT_TIMESTAMP WHERE id = :id`
     3. `DELETE FROM productos_etiquetas WHERE producto_id = :id` (se borran las etiquetas anteriores)
     4. `INSERT INTO productos_etiquetas ...` por cada etiqueta recibida (con `bindParam` en un `foreach`)
     5. `commit()`; en el `catch (PDOException)` → `rollBack()` y relanzar `RuntimeException`.
2. **Controlador `edit.php`**:
   - Recoger `id` por `GET` (`(int) $_GET['id']`).
   - Obtener `$producto = readProducto($id)`, `$categorias = obtenerCategorias()`, `$etiquetas = obtenerEtiquetas()` y `$etiquetasProducto = obtenerEtiquetasProducto($id)`.
   - Cargar `views/edit.view.php`.
3. **Controlador `update.php`**:
   - Recoger `id` por `GET`, los campos por `POST` y `etiquetas` (`$_POST['etiquetas'] ?? []`).
   - Instanciar `Producto`, llamar a `updateProducto($producto, $id, $etiquetas)`, definir `$notify`/`$error` y mostrar `views/index.view.php`.
4. **Vista `views/edit.view.php`**:
   - Copia de `new.view.php` con los campos precargados (`value="<?= $producto->nombre ?>"`…) y `action="update.php?id=<?= $id ?>"`.
   - Marcar la categoría del producto y añadir `checked` en cada checkbox cuyo id esté en `$etiquetasProducto`:
     ```php
     <input type="checkbox" name="etiquetas[]" value="<?= $id ?>"
            <?= in_array($id, $etiquetasProducto) ? 'checked' : '' ?>>
     ```

---

### 3.2. Mostrar Producto (`show.php`)

Muestra todos los detalles de un producto en modo **solo lectura** al pulsar el icono del ojo (<i class="bi bi-eye"></i>).

#### Tareas a realizar:
1. **Modelo (`models/ProductoModel.php`)**:
   - Crear `showProducto(int $id)` con sentencia preparada que devuelva `id`, `nombre`, `descripcion`, `categoria` (con `INNER JOIN` sobre `categorias`), `stock`, `precio` y `etiquetas` (reutilizando la subconsulta `GROUP_CONCAT` de `obtenerProductos()` con `WHERE productos.id = :id`). Se lee con `fetch()` en modo `FETCH_OBJ`.
   - Alternativa: reutilizar `readProducto()`, `obtenerCategorias()` y `obtenerEtiquetasProducto()` del apartado anterior.
2. **Controlador (`show.php`)**:
   - Recoger el `id` por `GET` (`show.php?id=...`), obtener los datos y cargar `views/show.view.php`.
3. **Vista (`views/show.view.php`)**:
   - Mostrar todos los campos con controles `disabled` o `readonly` (las etiquetas, como lista o *checkboxes* `disabled`).
   - Incluir solo un botón **Volver** que enlace a `index.php`.

---

### 3.3. Eliminar Producto (`delete.php`)

Elimina un producto a partir de su `id` al pulsar el icono de la papelera (<i class="bi bi-trash"></i>). La confirmación `onclick="return confirm('¿Confirmar eliminación del producto?')"` ya está en `index.view.php`.

#### Tareas a realizar:
1. **Modelo (`models/ProductoModel.php`)**:
   - Crear `deleteProducto(int $id): bool` con sentencia preparada:
     ```php
     DELETE FROM productos WHERE id = :id LIMIT 1
     ```
   - Las filas de `productos_etiquetas` **se eliminan solas** gracias a `ON DELETE CASCADE`, por lo que no hace falta una transacción ni un `DELETE` extra. (Si se prefiere borrarlas a mano, entonces sí se debe usar transacción.)
   - Si el producto está en `linea_pedido` (`ON DELETE RESTRICT`), MySQL lanzará una `PDOException` que el modelo debe capturar y relanzar como `RuntimeException` con un mensaje claro.
   - Devolver `$stmt->rowCount() > 0` para saber si realmente se borró alguna fila.
2. **Controlador (`delete.php`)**:
   - Recoger el `id` por `GET`, llamar a `deleteProducto($id)`, definir `$notify = 'Producto eliminado correctamente'` (o `$error`), recargar `$productos` y mostrar `views/index.view.php`.

---

### 3.4. Ordenar Productos (`order.php`)

Permite ordenar la tabla de forma ascendente por cualquiera de las columnas mostradas.

#### Tareas a realizar:
1. **Vista parcial (`views/partials/menu.partial.php`)**:
   - Añadir un desplegable **Ordenar** con enlaces a `order.php?criterio=X`, donde `X` es el número de columna: `1` id, `2` nombre, `3` descripción, `4` categoría, `5` etiquetas, `6` stock, `7` precio.
2. **Modelo (`models/ProductoModel.php`)**:
   - Crear `orderProductos(int $criterio): PDOStatement`, con la misma consulta de `obtenerProductos()` pero cambiando el `ORDER BY`.
   - **Importante:** en `ORDER BY` **no se pueden usar marcadores** (`:criterio`); PDO lo trataría como un literal y no ordenaría. Hay que **validar** el valor y concatenarlo:
     ```php
     if ($criterio < 1 || $criterio > 7) {
         $criterio = 1;
     }
     $sql = "... ORDER BY $criterio ASC";
     return $this->conexion->query($sql);
     ```
     Al ser un `int` validado en un rango, no hay riesgo de inyección SQL. Recordar fijar `FETCH_OBJ` antes de `query()`.
3. **Controlador (`order.php`)**:
   - Recoger `criterio` por `GET` (`(int) ($_GET['criterio'] ?? 1)`), ejecutar `orderProductos($criterio)`, definir un `$notify` indicando el criterio aplicado y cargar `views/index.view.php`.

---

### 3.5. Buscar o Filtrar Productos (`filter.php`)

Permite filtrar los productos que contengan una expresión en cualquiera de sus campos, **incluidas las etiquetas**.

#### Tareas a realizar:
1. **Vista parcial (`views/partials/menu.partial.php`)**:
   - Añadir un formulario `GET` con acción `filter.php`, un `<input type="search" name="expresion">` y un botón **Buscar**.
2. **Modelo (`models/ProductoModel.php`)**:
   - Crear `filterProductos(string $expresion): PDOStatement` con `prepare()` + `execute()`. Como `etiquetas` es un alias de subconsulta y no se puede usar en `WHERE`, se envuelve la consulta de listado en una tabla derivada:
     ```php
     $sql = "
         SELECT * FROM (
             SELECT
                 productos.id, productos.nombre, productos.descripcion,
                 categorias.nombre AS categoria,
                 (SELECT GROUP_CONCAT(DISTINCT etiquetas.nombre ORDER BY etiquetas.nombre SEPARATOR ', ')
                  FROM productos_etiquetas
                  INNER JOIN etiquetas ON productos_etiquetas.etiqueta_id = etiquetas.id
                  WHERE productos_etiquetas.producto_id = productos.id) AS etiquetas,
                 productos.stock, productos.precio
             FROM productos
             INNER JOIN categorias ON productos.categoria_id = categorias.id
         ) AS listado
         WHERE CONCAT_WS(' ', id, nombre, descripcion, categoria, etiquetas, stock, precio) LIKE :expresion
         ORDER BY id ASC
     ";
     $stmt = $this->conexion->prepare($sql);
     $stmt->bindValue(':expresion', '%' . $expresion . '%', PDO::PARAM_STR);
     $stmt->execute();
     return $stmt;
     ```
   - Los comodines `%` se añaden al **valor** que se vincula, nunca dentro de la SQL.
   - Con `ATTR_EMULATE_PREPARES => false` **no se puede repetir el mismo marcador con nombre** en una consulta; por eso se usa un único `LIKE` sobre `CONCAT_WS`.
3. **Controlador (`filter.php`)**:
   - Recoger `expresion` por `GET` (`trim($_GET['expresion'] ?? '')`), llamar a `filterProductos($expresion)`, definir `$notify` indicando la expresión filtrada y cargar `views/index.view.php`.

---

### Resumen de lo que debe crear el alumnado

| Funcionalidad | Controladores | Métodos en `ProductoModel` | Vistas |
|---|---|---|---|
| Editar | `edit.php`, `update.php` | `readProducto()`, `obtenerEtiquetasProducto()`, `updateProducto()` (transacción) | `edit.view.php` |
| Mostrar | `show.php` | `showProducto()` (o reutilizar `readProducto()`) | `show.view.php` |
| Eliminar | `delete.php` | `deleteProducto()` | Ninguna (reutiliza `index.view.php`) |
| Ordenar | `order.php` | `orderProductos()` | Modificar `menu.partial.php` |
| Buscar | `filter.php` | `filterProductos()` | Modificar `menu.partial.php` |
