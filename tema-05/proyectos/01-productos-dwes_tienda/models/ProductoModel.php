<?php

declare(strict_types=1);

class ProductoModel
{
    private mysqli $conexion;

    /**
     * Constructor: recibe la conexión mediante inyección de dependencias.
     */
    public function __construct(mysqli $conexion)
    {
        $this->conexion = $conexion;
    }

    /**
     * Obtiene todos los productos.
     */
    public function obtenerProductos(): mysqli_result
    {
        try {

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

        } catch (mysqli_sql_exception $e) {

            throw new Exception(
                'Error al obtener los productos: ' . $e->getMessage(),
                (int) $e->getCode(),
                $e
            );
        }
    }

    /**
     * Obtiene todos los productos.
     */
    public function obtenerCategorias(): mysqli_result
    {
        try {

            $sql = "SELECT id, nombre as categoria FROM categorias ORDER BY nombre ASC";

            // Ejecuto Prepare
            // Devuelve un objeto de la clase mysqli_stmt
            $stmt = $this->conexion->prepare($sql);

            // Ejecuto el  comando sql
            $stmt->execute();

            // Array asociativo con las categorias
            // Obtengo objeto de la clase mysqli_result
            $temas = $stmt->fetchAll(MYSQLI_ASSOC);

            // devuelvo el array asociativo
            return $temas;
        } catch (mysqli_sql_exception $e) {

            throw new Exception(
                'Error al obtener las categorias: ' . $e->getMessage(),
                (int) $e->getCode(),
                $e
            );
        } 
    }

    /*
        Método: createProducto
        Descripción: Añade nuevo producto a la tabla productos
        Parámetros:
            - $producto: objeto de la clase Producto
    */
    public function createProducto(Producto $producto){

        try {

        $prepare_sql = '
            INSERT INTO productos (
                id,
                nombre,
                descripcon,
                precio,
                stock,
                categoria_id
            ) VALUES (null, ?, ?, ?, ?, ?)
        ';

        // Obtengo objeto clase mysqli_stmt
        $stmt = $this->conexion->prepare($prepare_sql);

        // Vincular parámetros con el objeto $producto
        $stmt->bind_param(
            'ssdii',
            $producto->nombre,
            $producto->descripcion,
            $producto->precio,
            $producto->stock,
            $producto->categoria_id    
        );

        return $stmt->execute();

        } catch (mysqli_sql_exception $e) {

            throw new Exception(
                'Error al añadir nuevo producto: ' . $e->getMessage(),
                (int) $e->getCode(),
                $e
            );
        } 

    }

    /*
        Método: readProducto($id)
        Descripción: Obtiene en un objeto de la clase producto, todos los detalles del 
        producto a editar
        Parámetros:
            - $id - producto
        Devuelve:
            - Objeto de la clase producto
    */
    public function readProducto(int $id){

        try {

        $prepare_sql = '
            SELECT id, nombre, descripcion, precio, stock, categoria_id 
            FROM productos WHERE id = ? LIMIT 1;
        ';

        // Obtengo objeto clase mysqli_stmt
        $stmt = $this->conexion->prepare($prepare_sql);

        // Vincular parámetros con el objeto $producto
        $stmt->bind_param(
            'i',
            $id   
        );

        $stmt->execute();

        return $stmt->fetch();

        } catch (mysqli_sql_exception $e) {

            throw new Exception(
                'Error al añadir nuevo producto: ' . $e->getMessage(),
                (int) $e->getCode(),
                $e
            );
        } 

    }

    /*
        Método: updateProducto($producto, $id)
        Descripción: actualiza los detalles de un producto
        Parámetros:
            - $producto (objeto de la clase Producto)
            - $id - id del producto
    */
    public function updateProducto(Producto $producto, int $id){
        try {

        $prepare_sql = '
            UPDATE productos SET
                nombre = ?,
                descripcion = ?,
                precio = ?,
                stock = ?,
                categoria_id = ?
            WHERE id = ?
        ';

        // Obtengo objeto clase mysqli_stmt
        $stmt = $this->conexion->prepare($prepare_sql);

        // Vincular parámetros con el objeto $producto
        $stmt->bind_param('ssdiii',
            $producto->nombre,
            $producto->descripcion,
            $producto->precio,
            $producto->stock,
            $producto->categoria_id,
            $id
        );

        return $stmt->execute();

        } catch (mysqli_sql_exception $e) {

            throw new Exception(
                'Error al añadir nuevo producto: ' . $e->getMessage(),
                (int) $e->getCode(),
                $e
            );
        } 
    }
}