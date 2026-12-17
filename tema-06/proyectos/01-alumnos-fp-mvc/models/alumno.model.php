<?php

/**
 * Modelo de alumnos.
 * Para la demo trabaja con datos en memoria; para usar la base de datos
 * sustituir el cuerpo de cada método por consultas preparadas con $this->db().
 *
 *   $st = $this->db()->prepare('SELECT * FROM alumnos WHERE id = :id');
 *   $st->execute([':id' => $id]);
 *   return $st->fetch() ?: null;
 */
class alumnoModel extends Model
{
    /*
        Metodo: getAlumnos()
        Descripcion: Devuelve un array con todos los alumnos
    */

    public function getAlumnos()
    {
        try{
            $sql = "
                SELECT
                    alumnos.id,
                    CONCAT_WS(', ', alumnos.apellidos, alumnos.nombre) as alumno,
                    alumnos.email,
                    alumnos.nacionalidad,
                    alumnos.dni,
                    alumnos.fecha_nac,
                    TIMESTAMPDIFF(YEAR, alumnos.fecha_nac, CURRENT_DATE) as edad,
                    cursos.`nombreCorto` as curso
                FROM alumnos
                    INNER JOIN cursos ON alumnos.curso_id = cursos.id
                ORDER BY alumnos.id;
            ";

            // Conectar con la base de datos
            $db = $this->db();

            // Preparo la consulta
            $stmt = $db->prepare($sql);

            // Ejecutamos la consulta
            $stmt->execute();

            return $stmt;
        } catch (PDOException $e) {
            //Manejar el error de conexion o consulta
            throw new Exception("Error al obtener los alumnos: " . $e->getMessage());
        }
    }

}
