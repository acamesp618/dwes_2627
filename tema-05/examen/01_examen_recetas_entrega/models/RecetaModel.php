<?php

declare(strict_types=1);

/*
    Clase: RecetaModel
    Descripción: Modelo que gestiona las operaciones CRUD sobre la tabla recetas
                 (relación 1:N con categorias y M:N con ingredientes)
*/
class RecetaModel
{
    private PDO $conexion;

    // Valores válidos del ENUM dificultad
    public const DIFICULTADES = ['facil' => 'Fácil', 'media' => 'Media', 'dificil' => 'Difícil'];

    public function __construct(PDO $conexion)
    {
        $this->conexion = $conexion;
    }

    /*
        Método: sqlListado()
        Descripción: SELECT base del listado (receta + categoría + ingredientes concatenados) sin ORDER BY
    */
    private function sqlListado(): string
    {
        return "
            SELECT
                recetas.id,
                recetas.titulo,
                recetas.descripcion,
                categorias.nombre AS categoria,
                (
                    SELECT GROUP_CONCAT(DISTINCT ingredientes.nombre ORDER BY ingredientes.nombre SEPARATOR ', ')
                    FROM recetas_ingredientes
                    INNER JOIN ingredientes
                        ON recetas_ingredientes.ingrediente_id = ingredientes.id
                    WHERE recetas_ingredientes.receta_id = recetas.id
                ) AS ingredientes,
                recetas.tiempo_minutos,
                recetas.raciones,
                recetas.dificultad
            FROM recetas
            INNER JOIN categorias
                ON recetas.categoria_id = categorias.id
        ";
    }

    /*
        Método: obtenerRecetas()
        Descripción: Consulta todas las recetas con su categoría e ingredientes ordenadas por ID
        Devuelve: PDOStatement (filas como stdClass)
    */
    public function obtenerRecetas(): PDOStatement
    {
        try {
            $this->conexion->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_OBJ);

            return $this->conexion->query($this->sqlListado() . ' ORDER BY recetas.id ASC');

        } catch (PDOException $e) {
            throw new RuntimeException(
                'Error al obtener las recetas: ' . $e->getMessage(),
                (int) $e->getCode(),
                $e
            );
        }
    }

    /*
        Método: obtenerCategorias()
        Descripción: Devuelve [id => categoria] ordenado alfabéticamente
    */
    public function obtenerCategorias(): array
    {
        try {
            $this->conexion->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_KEY_PAIR);

            return $this->conexion
                ->query('SELECT id, nombre AS categoria FROM categorias ORDER BY nombre ASC')
                ->fetchAll();

        } catch (PDOException $e) {
            throw new Exception(
                'Error al obtener las categorias: ' . $e->getMessage(),
                (int) $e->getCode(),
                $e
            );
        }
    }

    /*
        Método: obtenerIngredientes()
        Descripción: Devuelve [id => ingrediente] ordenado alfabéticamente
    */
    public function obtenerIngredientes(): array
    {
        try {
            $this->conexion->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_KEY_PAIR);

            return $this->conexion
                ->query('SELECT id, nombre AS ingrediente FROM ingredientes ORDER BY nombre ASC')
                ->fetchAll();

        } catch (PDOException $e) {
            throw new Exception(
                'Error al obtener los ingredientes: ' . $e->getMessage(),
                (int) $e->getCode(),
                $e
            );
        }
    }

    /*
        Método: insertarIngredientes()
        Descripción: Inserta las filas de la tabla intermedia para una receta (se usa dentro de una transacción)
    */
    private function insertarIngredientes(int $receta_id, array $ingredientes): void
    {
        $stmt = $this->conexion->prepare('
            INSERT INTO recetas_ingredientes (receta_id, ingrediente_id)
            VALUES (:receta_id, :ingrediente_id)
        ');
        $stmt->bindValue(':receta_id', $receta_id, PDO::PARAM_INT);
        $ingrediente_id = 0;
        $stmt->bindParam(':ingrediente_id', $ingrediente_id, PDO::PARAM_INT);

        foreach (array_unique($ingredientes) as $valor) {
            $ingrediente_id = (int) $valor;
            $stmt->execute();
        }
    }

    /*
        Método: createReceta()
        Descripción: Inserta una receta y sus ingredientes en UNA ÚNICA TRANSACCIÓN
        Lanza: RuntimeException - Si falla, tras hacer rollBack
    */
    public function createReceta(Receta $receta, array $ingredientes): bool
    {
        try {
            $this->conexion->beginTransaction();

            $stmt = $this->conexion->prepare('
                INSERT INTO recetas (titulo, descripcion, tiempo_minutos, raciones, dificultad, categoria_id)
                VALUES (:titulo, :descripcion, :tiempo_minutos, :raciones, :dificultad, :categoria_id)
            ');
            $stmt->bindValue(':titulo', $receta->titulo, PDO::PARAM_STR);
            $stmt->bindValue(':descripcion', $receta->descripcion, PDO::PARAM_STR);
            $stmt->bindValue(':tiempo_minutos', $receta->tiempo_minutos, PDO::PARAM_INT);
            $stmt->bindValue(':raciones', $receta->raciones, PDO::PARAM_INT);
            $stmt->bindValue(':dificultad', $receta->dificultad, PDO::PARAM_STR);
            $stmt->bindValue(':categoria_id', $receta->categoria_id, PDO::PARAM_INT);
            $stmt->execute();

            $receta_id = (int) $this->conexion->lastInsertId();

            $this->insertarIngredientes($receta_id, $ingredientes);

            $this->conexion->commit();

            return true;

        } catch (PDOException $e) {
            if ($this->conexion->inTransaction()) {
                $this->conexion->rollBack();
            }

            throw new RuntimeException(
                'Error al añadir nueva receta: ' . $e->getMessage(),
                (int) $e->getCode(),
                $e
            );
        }
    }

        /*
        Método: readReceta()
        Descripción: Devuelve la receta como objeto Receta (FETCH_CLASS) o null si no existe
    */
    public function readReceta(int $id): ?Receta
    {
        try {
            $prepare_sql = '
                SELECT id, titulo, descripcion, tiempo_minutos, raciones, dificultad, categoria_id
                FROM recetas
                WHERE id = :id
                LIMIT 1
            ';

            $stmt = $this->conexion->prepare($prepare_sql);
            $stmt->bindValue(':id', $id, PDO::PARAM_INT);
            $stmt->execute();

            $stmt->setFetchMode(PDO::FETCH_CLASS, 'Receta');
            $receta = $stmt->fetch();

            return $receta ?: null;

        } catch (PDOException $e) {
            throw new RuntimeException(
                'Error al leer la receta: ' . $e->getMessage(),
                (int) $e->getCode(),
                $e
            );
        }
    }

    /*
        Método: obtenerIngredientesReceta()
        Descripción: Devuelve el array de ids de los ingredientes de la receta

    */
    public function obtenerIngredientesReceta(int $id): array
    {
        try {
            $prepare_sql = '
                SELECT ingrediente_id
                FROM recetas_ingredientes
                WHERE receta_id = :id
            ';

            $stmt = $this->conexion->prepare($prepare_sql);
            $stmt->bindValue(':id', $id, PDO::PARAM_INT);
            $stmt->execute();

            return $stmt->fetchAll(PDO::FETCH_COLUMN);

        } catch (PDOException $e) {
            throw new RuntimeException(
                'Error al obtener los ingredientes de la receta: ' . $e->getMessage(),
                (int) $e->getCode(),
                $e
            );
        }
    }

    /*
        Método: updateReceta()
        Descripción: En transacción, actualiza la receta, borra sus ingredientes anteriores y los vuelve a insertar
    */
    public function updateReceta(Receta $receta, int $id, array $ingredientes): bool
    {
        try {
            // Iniciamos transaccion
            $this->conexion->beginTransaction();

            // Preparamos la sentencia de actualizacion
            $stmt = $this->conexion->prepare('
                UPDATE recetas SET
                    titulo = :titulo,
                    descripcion = :descripcion,
                    tiempo_minutos = :tiempo_minutos,
                    raciones = :raciones,
                    dificultad = :dificultad,
                    categoria_id = :categoria_id,
                    update_at = CURRENT_TIMESTAMP
                WHERE id = :id
            ');
            // Vinculamos valores y ejecutamos
            $stmt->bindValue(':titulo', $receta->titulo, PDO::PARAM_STR);
            $stmt->bindValue(':descripcion', $receta->descripcion, PDO::PARAM_STR);
            $stmt->bindValue(':tiempo_minutos', $receta->tiempo_minutos, PDO::PARAM_INT);
            $stmt->bindValue(':raciones', $receta->raciones, PDO::PARAM_INT);
            $stmt->bindValue(':dificultad', $receta->dificultad, PDO::PARAM_STR);
            $stmt->bindValue(':categoria_id', $receta->categoria_id, PDO::PARAM_INT);
            $stmt->bindValue(':id', $id, PDO::PARAM_INT);
            $stmt->execute();

            // Preparamos la sentencia de borrado
            $stmt_delete = $this->conexion->prepare('
                DELETE FROM recetas_ingredientes
                WHERE receta_id = :receta_id
            ');
            // Vinculamos valores y ejecutamos
            $stmt_delete->bindValue(':receta_id', $id, PDO::PARAM_INT);
            $stmt_delete->execute();

            $this->insertarIngredientes($id, $ingredientes);

            // Confirmamos la transaccion
            $this->conexion->commit();

            return true;

        } catch (PDOException $e) {
            if ($this->conexion->inTransaction()) {
                $this->conexion->rollBack();
            }

            throw new RuntimeException(
                'Error al actualizar la receta: ' . $e->getMessage(),
                (int) $e->getCode(),
                $e
            );
        }
    }

    /*
        Método: showReceta()
        Descripción: Devuelve el detalle de una receta (con categoría e ingredientes) o null si no existe

    */
    public function showReceta(int $id): ?object
    {
        try {

            // Preparamos la sentencia de mostrado con limite de un registro
            $stmt = $this->conexion->prepare($this->sqlListado() . ' WHERE recetas.id = :id LIMIT 1');
            // Vinculamos valores y ejecutamos
            $stmt->bindValue(':id', $id, PDO::PARAM_INT);
            $stmt->execute();

            // Extraemos el registro unico
            $receta = $stmt->fetch(PDO::FETCH_OBJ);

            return $receta ?: null;

        } catch (PDOException $e) {
            throw new RuntimeException(
                'Error al mostrar la receta: ' . $e->getMessage(),
                (int) $e->getCode(),
                $e
            );
        }
    }

    /*
        Método: deleteReceta()
        Descripción: En transacción, borra primero las filas de recetas_ingredientes y después la receta

    */
    public function deleteReceta(int $id): bool
    {
        try {
            // Iniciamos transaccion
            $this->conexion->beginTransaction();

            // Preparamos la sentencia de borrado
            $stmt_ing = $this->conexion->prepare('
                DELETE FROM recetas_ingredientes
                WHERE receta_id = :id
            ');
            // Vinculamos el parametro id como entero y ejecutamos la sentencia
            $stmt_ing->bindValue(':id', $id, PDO::PARAM_INT);
            $stmt_ing->execute();

            $stmt_receta = $this->conexion->prepare('
                DELETE FROM recetas
                WHERE id = :id
                LIMIT 1
            ');
            // Vinculamos el parametro id como entero y ejecutamos la sentencia
            $stmt_receta->bindValue(':id', $id, PDO::PARAM_INT);
            $stmt_receta->execute();

            // Comprobamos que el contador de filas afectadas sea mayor que 0
            $eliminado = $stmt_receta->rowCount() > 0;
               
            // Confirmamos la transaccion
            $this->conexion->commit();

            return $eliminado;

        } catch (PDOException $e) {
            if ($this->conexion->inTransaction()) {
                $this->conexion->rollBack();
            }

            throw new RuntimeException(
                'Error al eliminar la receta: ' . $e->getMessage(),
                (int) $e->getCode(),
                $e
            );
        }
    }

}
