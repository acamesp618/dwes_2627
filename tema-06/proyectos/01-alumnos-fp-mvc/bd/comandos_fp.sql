-- Documento para insertar instrucciones sql a usar en la base datos fp - alumnos.
USE fp;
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