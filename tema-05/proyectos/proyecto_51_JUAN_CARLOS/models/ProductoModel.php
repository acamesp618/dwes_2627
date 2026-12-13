<?php

// Activa el tipado estricto
declare(strict_types=1);

/*
    Clase: ProductoModel
    Descripción: Modelo que gestiona las operaciones CRUD sobre la tabla productos y la consulta de categorías
*/
class ProductoModel
{
    // Manejador de la conexión a la base de datos
    private mysqli $conexion;

    /*
        Método: __construct()
        Descripción: Inicializa el modelo inyectando la conexión activa a la base de datos
        Parámetros:
            - $conexion (mysqli): Objeto de conexión mysqli activo
        Devuelve: void
    */
    public function __construct(mysqli $conexion)
    {
        // Almacena la conexión recibida en la propiedad privada
        $this->conexion = $conexion;
    }

    /*
        Método: obtenerProductos()
        Descripción: Consulta todos los productos junto con el nombre de su categoría ordenados por ID
        Parámetros: Ninguno
        Devuelve: mysqli_result - Conjunto de resultados de la consulta SQL
    */
    public function obtenerProductos(): mysqli_result
    {
        try {

            // Consulta SQL para seleccionar los productos y su categoría mediante INNER JOIN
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

            // Ejecuta la consulta directa y devuelve el objeto mysqli_result
            return $this->conexion->query($sql);
        } catch (mysqli_sql_exception $e) {

            // Relanza una excepción descriptiva si falla la consulta
            throw new Exception(
                'Error al obtener los productos: ' . $e->getMessage(),
                (int) $e->getCode(),
                $e
            );
        }
    }

    /*
        Método: obtenerCategorias()
        Descripción: Obtiene todas las categorías ordenadas alfabéticamente para poblar listas desplegables
        Parámetros: Ninguno
        Devuelve: array - Array asociativo con el id y nombre (categoria) de cada categoría
    */
    public function obtenerCategorias(): array
    {
        try {

            // Consulta SQL para obtener todas las categorías ordenadas por nombre
            $sql = "SELECT id, nombre as categoria FROM categorias ORDER BY nombre ASC";

            // Ejecuta la consulta directa al no requerir parámetros de entrada
            $resultado = $this->conexion->query($sql);

            // Extrae y devuelve todas las filas como un array asociativo
            return $resultado->fetch_all(MYSQLI_ASSOC);


            // Retorno inalcanzable
            return $temas;
        } catch (mysqli_sql_exception $e) {

            // Relanza una excepción descriptiva si falla la consulta de categorías
            throw new Exception(
                'Error al obtener las categorias: ' . $e->getMessage(),
                (int) $e->getCode(),
                $e
            );
        }
    }

    /*
        Método: createProducto()
        Descripción: Inserta un nuevo registro en la tabla productos mediante sentencia preparada
        Parámetros:
            - $producto (Producto): Objeto con los datos del nuevo producto a insertar
        Devuelve: bool - true si la inserción tuvo éxito, false en caso contrario
    */
    public function createProducto(Producto $producto):bool
    {

        try {

            // Plantilla SQL parametrizada para insertar un nuevo producto
            $prepare_sql = '
            INSERT INTO productos (
                id,
                nombre,
                descripcion,
                precio,
                stock,
                categoria_id
            ) VALUES (null, ?, ?, ?, ?, ?)
        ';

            // Prepara la sentencia SQL y obtiene el objeto mysqli_stmt
            $stmt = $this->conexion->prepare($prepare_sql);

            // Vincula las propiedades del objeto $producto a los marcadores (?) indicando sus tipos (ssdii)
            $stmt->bind_param(
                'ssdii',
                $producto->nombre,
                $producto->descripcion,
                $producto->precio,
                $producto->stock,
                $producto->categoria_id
            );

            // Ejecuta la sentencia preparada y devuelve el resultado booleano
            return $stmt->execute();
            
        } catch (mysqli_sql_exception $e) {

            // Relanza una excepción descriptiva si falla la inserción
            throw new Exception(
                'Error al añadir nuevo producto: ' . $e->getMessage(),
                (int) $e->getCode(),
                $e
            );
        }
    }

    /*
        Método: readProducto()
        Descripción: Obtiene los datos de un producto a partir de su ID mediante sentencia preparada
        Parámetros:
            - $id (int): Identificador único del producto a consultar
        Devuelve: ?Producto - Objeto de la clase Producto con los datos del registro, o null si no existe
    */
    public function readProducto(int $id): ?Producto
    {

        try {

            // Plantilla SQL parametrizada para buscar un único producto por su ID
            $prepare_sql = '
            SELECT id, nombre, descripcion, precio, stock, categoria_id 
            FROM productos WHERE id = ? LIMIT 1;
        ';

            // Prepara la sentencia SQL y obtiene el objeto mysqli_stmt
            $stmt = $this->conexion->prepare($prepare_sql);

            // Vincula el parámetro $id como entero ('i') al marcador (?)
            $stmt->bind_param(
                'i',
                $id
            );

            // Ejecuta la consulta preparada en el servidor MySQL
            $stmt->execute();

            // Obtiene el resultado y devuelve la fila hidratada como instancia de Producto (o null)
            return $stmt->get_result()->fetch_object('Producto');

        } catch (mysqli_sql_exception $e) {

            // Relanza una excepción descriptiva si falla la lectura del producto
            throw new Exception(
                'Error al leer producto: ' . $e->getMessage(),
                (int) $e->getCode(),
                $e
            );
        }
    }

    /*
        Método: updateProducto()
        Descripción: Actualiza los datos de un producto existente en la base de datos
        Parámetros:
            - $producto (Producto): Objeto con los nuevos datos del producto
            - $id (int): Identificador único del producto que se va a actualizar
        Devuelve: bool - true si la actualización se ejecutó correctamente, false en caso contrario
    */
    public function updateProducto(Producto $producto, int $id): bool
    {
        try {

            // Plantilla SQL parametrizada para actualizar las columnas del producto según su ID
            $prepare_sql = '
            UPDATE productos SET
                nombre = ?,
                descripcion = ?,
                precio = ?,
                stock = ?,
                categoria_id = ?
            WHERE id = ?
        ';

            // Prepara la sentencia SQL y obtiene el objeto mysqli_stmt
            $stmt = $this->conexion->prepare($prepare_sql);

            // Vincula las propiedades del producto y el $id a los marcadores (?) con sus tipos (ssdiii)
            $stmt->bind_param(
                'ssdiii',
                $producto->nombre,
                $producto->descripcion,
                $producto->precio,
                $producto->stock,
                $producto->categoria_id,
                $id
            );

            // Ejecuta la actualización y devuelve true o false
            return $stmt->execute();
        } catch (mysqli_sql_exception $e) {

            // Relanza una excepción descriptiva si falla la actualización
            throw new Exception(
                'Error al añadir nuevo producto: ' . $e->getMessage(),
                (int) $e->getCode(),
                $e
            );
        }
    }

    /*
        Método: deleteProducto()
        Descripción: Elimina un producto de la base de datos a partir de su ID mediante sentencia preparada
        Parámetros:
            - $id (int): Identificador único del producto a eliminar
        Devuelve: bool - true si la sentencia se ejecutó correctamente, false en caso contrario
    */
    public function deleteProducto(int $id): bool
    {
        try {

            // Plantilla SQL parametrizada para eliminar un producto por su ID
            $prepare_sql = 'DELETE FROM productos WHERE id = ? LIMIT 1';

            // Prepara la sentencia SQL y obtiene el objeto mysqli_stmt
            $stmt = $this->conexion->prepare($prepare_sql);

            // Vincula el parámetro $id como entero ('i') al marcador (?)
            $stmt->bind_param('i', $id);

            // Ejecuta la eliminación y devuelve true o false
            return $stmt->execute();
        } catch (mysqli_sql_exception $e) {

            // Relanza una excepción descriptiva (p. ej. si el producto está referenciado en linea_pedido)
            throw new Exception(
                'Error al eliminar el producto: ' . $e->getMessage(),
                (int) $e->getCode(),
                $e
            );
        }
    }

    /*
        Método: orderProductos()
        Descripción: Consulta todos los productos ordenados ascendentemente por la columna indicada
        Parámetros:
            - $criterio (int): Número de columna (1: id, 2: nombre, 3: descripcion, 4: categoria, 5: stock, 6: precio)
        Devuelve: mysqli_result - Conjunto de resultados de la consulta SQL
    */
    public function orderProductos(int $criterio): mysqli_result
    {
        try {

            // Si el criterio no está entre 1 y 6 se ordena por defecto por id
            if ($criterio < 1 || $criterio > 6) {
                $criterio = 1;
            }

            // Consulta SQL ordenada por el número de columna (ya validado, se interpola de forma segura)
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
                ORDER BY $criterio ASC
            ";

            // Ejecuta la consulta directa y devuelve el objeto mysqli_result
            return $this->conexion->query($sql);
        } catch (mysqli_sql_exception $e) {

            // Relanza una excepción descriptiva si falla la consulta
            throw new Exception(
                'Error al ordenar los productos: ' . $e->getMessage(),
                (int) $e->getCode(),
                $e
            );
        }
    }

    /*
        Método: filterProductos()
        Descripción: Consulta los productos cuyos campos contengan la expresión indicada
        Parámetros:
            - $expresion (string): Texto a buscar en cualquiera de los campos mostrados
        Devuelve: mysqli_result - Conjunto de resultados de la consulta SQL
    */
    public function filterProductos(string $expresion): mysqli_result
    {
        try {

            // Plantilla SQL parametrizada que busca la expresión en la concatenación de todos los campos
            $prepare_sql = "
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

            // Añade los comodines para buscar la expresión en cualquier posición
            $expresion = '%' . $expresion . '%';

            // Prepara la sentencia SQL y obtiene el objeto mysqli_stmt
            $stmt = $this->conexion->prepare($prepare_sql);

            // Vincula la expresión como cadena ('s') al marcador (?)
            $stmt->bind_param('s', $expresion);

            // Ejecuta la consulta preparada en el servidor MySQL
            $stmt->execute();

            // Devuelve el conjunto de resultados
            return $stmt->get_result();
        } catch (mysqli_sql_exception $e) {

            // Relanza una excepción descriptiva si falla el filtrado
            throw new Exception(
                'Error al filtrar los productos: ' . $e->getMessage(),
                (int) $e->getCode(),
                $e
            );
        }
    }
}
