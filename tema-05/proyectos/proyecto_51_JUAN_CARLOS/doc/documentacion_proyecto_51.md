# Proyecto 5.1 — CRUD Tabla Productos (`dwes_tienda`) con `mysqli`

## 1. Descripción General

Aplicación web desarrollada en PHP 8 bajo arquitectura **MVC Light** y Programación Orientada a Objetos utilizando la extensión **`mysqli`** para gestionar el CRUD de la tabla `productos` de la base de datos `dwes_tienda`.

### Estructura actual del proyecto

```text
01-productos-dwes_tienda/
├── bd/
│   ├── dwes_tienda.sql
│   └── user_dwes_tienda.sql
├── class/
│   ├── Conexion.php
│   └── Producto.php
├── config/
│   └── configDB.php
├── doc/
│   └── documentacion_proyecto_51.md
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
│   ├── edit.view.php
│   ├── error.view.php
│   ├── index.view.php
│   └── new.view.php
├── create.php
├── edit.php
├── index.php
├── new.php
└── update.php
```

### Base de datos y clases base

- **`config/configDB.php`**: Define las constantes `DB_HOST`, `DB_NAME` (`dwes_tienda`), `DB_USER` (`user_dwes_tienda`) y `DB_PASS`.
- **`class/Conexion.php`**: Establece la conexión con MySQL mediante `mysqli`, activa el reporte estricto de excepciones (`MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT`) y fija el charset `utf8mb4`.
- **`class/Producto.php`**: Entidad sin encapsulamiento que representa un producto (`id`, `nombre`, `descripcion`, `precio`, `stock`, `categoria_id`). Su constructor emplea el operador `??` para ser compatible con `fetch_object('Producto')`.
- **`views/error.view.php`**: Vista a la que desvían los controladores en el bloque `catch (Exception $e)` mostrando los detalles de la excepción en una tabla.

---

## 2. Funcionalidades Implementadas

### 2.1. Listar Productos

Muestra en una tabla HTML todos los productos junto con el nombre de su categoría y el total de registros.

- **Modelo (`ProductoModel::obtenerProductos()`)**:
  Ejecuta una consulta `SELECT` con `INNER JOIN` sobre `categorias` y devuelve un objeto `mysqli_result`.
  ```php
  public function obtenerProductos(): mysqli_result
  {
      $sql = '
          SELECT
              productos.id,
              productos.nombre,
              productos.descripcion,
              categorias.nombre AS categoria,
              productos.stock,
              productos.precio
          FROM productos
          INNER JOIN categorias
              ON productos.categoria_id = categorias.id
          ORDER BY productos.id
      ';
      return $this->conexion->query($sql);
  }
  ```
- **Controlador (`index.php`)**:
  Abre la conexión, instancia `ProductoModel`, obtiene los productos en `$productos` y carga `views/index.view.php` dentro de un bloque `try-catch-finally`.
- **Vista (`views/index.view.php`)**:
  Recorre `$productos` fila a fila mediante `while ($producto = $productos->fetch_object())` y muestra el total con `$productos->num_rows`.

---

### 2.2. Añadir Nuevo Producto

Permite dar de alta un producto mediante un formulario con desplegable dinámico de categorías.

- **Modelo (`ProductoModel`)**:
  - `obtenerCategorias(): array`: Devuelve todas las categorías como array asociativo (`fetch_all(MYSQLI_ASSOC)`).
  - `createProducto(Producto $producto): bool`: Inserta el producto mediante sentencia preparada (`prepare` + `bind_param`).
  ```php
  $prepare_sql = '
      INSERT INTO productos (id, nombre, descripcion, precio, stock, categoria_id)
      VALUES (null, ?, ?, ?, ?, ?)
  ';
  $stmt = $this->conexion->prepare($prepare_sql);
  $stmt->bind_param(
      'ssdii',
      $producto->nombre,
      $producto->descripcion,
      $producto->precio,
      $producto->stock,
      $producto->categoria_id
  );
  return $stmt->execute();
  ```
- **Controladores**:
  1. **`new.php`**: Obtiene las categorías con `obtenerCategorias()`, instancia un `Producto` vacío y carga `views/new.view.php`.
  2. **`create.php`**: Recoge los datos enviados por `POST`, instancia el objeto `Producto`, ejecuta `createProducto($producto)`, define el mensaje `$notify` o `$error` y recarga el listado en `views/index.view.php`.
- **Vista (`views/new.view.php`)**:
  Formulario `POST` con acción `create.php` y selector dinámico de categorías generado a partir de `$categorias`.

---

### 2.3. Editar Producto

Permite modificar los datos de un producto existente seleccionándolo desde la columna de acciones de la tabla.

- **Modelo (`ProductoModel`)**:
  - `readProducto(int $id): ?Producto`: Obtiene los datos del producto por su `id` y devuelve una instancia de `Producto`.
    ```php
    $stmt = $this->conexion->prepare('
        SELECT id, nombre, descripcion, precio, stock, categoria_id 
        FROM productos WHERE id = ? LIMIT 1;
    ');
    $stmt->bind_param('i', $id);
    $stmt->execute();
    return $stmt->get_result()->fetch_object('Producto');
    ```
  - `updateProducto(Producto $producto, int $id): bool`: Actualiza el registro mediante sentencia preparada.
    ```php
    $stmt = $this->conexion->prepare('
        UPDATE productos SET
            nombre = ?, descripcion = ?, precio = ?, stock = ?, categoria_id = ?
        WHERE id = ?
    ');
    $stmt->bind_param(
        'ssdiii',
        $producto->nombre,
        $producto->descripcion,
        $producto->precio,
        $producto->stock,
        $producto->categoria_id,
        $id
    );
    return $stmt->execute();
    ```
- **Controladores**:
  1. **`edit.php`**: Recibe el parámetro `id` por `GET`, recupera el producto con `readProducto($id)` y las categorías con `obtenerCategorias()`, y carga `views/edit.view.php`.
  2. **`update.php`**: Recibe `id` por `GET` y los campos modificados por `POST`, instancia `Producto`, llama a `updateProducto($producto, $id)` y muestra `views/index.view.php` con la notificación.
- **Vista (`views/edit.view.php`)**:
  Formulario precargado con las propiedades de `$producto` que envía los datos a `update.php?id=<?= $id ?>`.

---

## 3. Funcionalidades Pendientes (A realizar por el alumnado)

Para todas las funcionalidades siguientes se debe mantener la estructura **`try-catch-finally`** de los controladores existentes, desviando cualquier excepción a `views/error.view.php`.

### 3.1. Mostrar Producto (`show.php`)

Muestra todos los detalles de un producto en modo **solo lectura** al pulsar el icono del ojo (<i class="bi bi-eye"></i>) en la tabla principal.

#### Tareas a realizar:
1. **Modelo (`models/ProductoModel.php`)**:
   - Reutilizar el método `readProducto(int $id)` junto con `obtenerCategorias()` (o crear un método específico que incluya el nombre de la categoría mediante `INNER JOIN`).
2. **Controlador (`show.php`)**:
   - Recoger el `id` enviado por `GET` (`show.php?id=...`).
   - Obtener los datos del producto (y las categorías si se reutiliza el formulario bloqueado).
   - Cargar la vista `views/show.view.php`.
3. **Vista (`views/show.view.php`)**:
   - Mostrar los campos del producto (`id`, `nombre`, `descripcion`, `categoria`, `stock`, `precio`) con controles `disabled` o `readonly`.
   - Incluir únicamente un botón **Volver** que enlace a `index.php`.

---

### 3.2. Eliminar Producto (`delete.php`)

Elimina un producto de la base de datos a partir de su `id` al pulsar el icono de la papelera (<i class="bi bi-trash"></i>).

#### Tareas a realizar:
1. **Modelo (`models/ProductoModel.php`)**:
   - Crear el método `deleteProducto(int $id): bool` usando sentencia preparada:
     ```php
     DELETE FROM productos WHERE id = ? LIMIT 1
     ```
   - Nota: Si el producto está referenciado en `linea_pedido` (`ON DELETE RESTRICT`), MySQL lanzará una `mysqli_sql_exception` que el modelo debe capturar y relanzar como `Exception`.
2. **Controlador (`delete.php`)**:
   - Recoger el `id` por `GET` (`delete.php?id=...`).
   - Llamar a `$productoModel->deleteProducto($id)` y definir `$notify = 'Producto eliminado correctamente'` (o `$error`).
   - Volver a cargar `$productos = $productoModel->obtenerProductos()` y mostrar `views/index.view.php`.
3. **Vista (`views/index.view.php`)**:
   - Añadir confirmación en el enlace de borrado para evitar eliminaciones accidentales:
     ```html
     onclick="return confirm('¿Confirmar eliminación del producto?')"
     ```

---

### 3.3. Ordenar Productos (`order.php`)

Permite ordenar la tabla de productos de forma ascendente por cualquiera de las columnas mostradas.

#### Tareas a realizar:
1. **Vista parcial (`views/partials/menu.partial.php`)**:
   - Añadir un desplegable **Ordenar** con enlaces a `order.php?criterio=X`, donde `X` es el número de columna (`1`: id, `2`: nombre, `3`: descripcion, `4`: categoria, `5`: stock, `6`: precio).
2. **Modelo (`models/ProductoModel.php`)**:
   - Crear el método `orderProductos(int $criterio): mysqli_result`.
   - Utilizar una sentencia preparada o interpolar de forma segura el número de columna en `ORDER BY`:
     ```php
     $sql = '
         SELECT
             productos.id,
             productos.nombre,
             productos.descripcion,
             categorias.nombre AS categoria,
             productos.stock,
             productos.precio
         FROM productos
         INNER JOIN categorias
             ON productos.categoria_id = categorias.id
         ORDER BY ? ASC
     ';
     ```
     *(O bien validar que `$criterio` esté entre 1 y 6 y aplicar `ORDER BY $criterio ASC`).*
3. **Controlador (`order.php`)**:
   - Recoger `criterio` por `GET` (`(int) $_GET['criterio']`).
   - Ejecutar `$productos = $productoModel->orderProductos($criterio)`.
   - Definir un mensaje `$notify` indicando el criterio aplicado y cargar `views/index.view.php`.

---

### 3.4. Buscar o Filtrar Productos (`filter.php`)

Permite filtrar los productos que contengan una expresión de búsqueda en cualquiera de sus campos.

#### Tareas a realizar:
1. **Vista parcial (`views/partials/menu.partial.php`)**:
   - Añadir en la barra de navegación un formulario `GET` con acción `filter.php`, un `<input type="search" name="expresion">` y un botón **Buscar**.
2. **Modelo (`models/ProductoModel.php`)**:
   - Crear el método `filterProductos(string $expresion): mysqli_result` utilizando una consulta preparada con el operador `LIKE` o `CONCAT_WS`:
     ```php
     $sql = "
         SELECT
             productos.id,
             productos.nombre,
             productos.descripcion,
             categorias.nombre AS categoria,
             productos.stock,
             productos.precio
         FROM productos
         INNER JOIN categorias
             ON productos.categoria_id = categorias.id
         WHERE CONCAT_WS(' ',
             productos.id,
             productos.nombre,
             productos.descripcion,
             categorias.nombre,
             productos.stock,
             productos.precio
         ) LIKE ?
         ORDER BY productos.id ASC
     ";
     ```
   - Vincular el parámetro con comodines: `$expresion = '%' . $expresion . '%'`.
3. **Controlador (`filter.php`)**:
   - Recoger `expresion` por `GET`.
   - Llamar a `$productos = $productoModel->filterProductos($expresion)`.
   - Definir `$notify` indicando la expresión filtrada y cargar `views/index.view.php`.
