<?php

// Activa el tipado estricto
declare(strict_types=1);

/*
    Clase: Conexion
    Descripción: Gestiona la conexión a la base de datos mediante la extensión mysqli
*/
class Conexion
{
    // Constantes privadas con las credenciales de conexión
    private const HOST = DB_HOST;
    private const USUARIO = DB_USER;
    private const PASSWORD = DB_PASS;
    private const BASE_DATOS = DB_NAME;

    // Instancia activa de la clase mysqli
    private mysqli $conexion;

    /*
        Método: __construct()
        Descripción: Establece la conexión con la base de datos y configura la codificación utf8mb4
        Parámetros: Ninguno
        Devuelve: void (lanza Exception si falla la conexión)
    */
    public function __construct()
    {
        try {
            // Configura mysqli para lanzar excepciones mysqli_sql_exception en caso de error
            mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

            // Crea la instancia mysqli y abre la conexión con el servidor MySQL
            $this->conexion = new mysqli(
                self::HOST,
                self::USUARIO,
                self::PASSWORD,
                self::BASE_DATOS
            );

            // Define el juego de caracteres utf8mb4 para la conexión
            $this->conexion->set_charset('utf8mb4');

        } catch (mysqli_sql_exception $e) {

            // Captura la excepción de mysqli y relanza una Exception genérica descriptiva
            throw new Exception(
                'Error al conectar con la base de datos: ' . $e->getMessage(),
                (int) $e->getCode(),
                $e
            );
        }
    }

    /*
        Método: getConexion()
        Descripción: Obtiene el manejador de la conexión activa a la base de datos
        Parámetros: Ninguno
        Devuelve: mysqli - Objeto de conexión mysqli
    */
    public function getConexion(): mysqli
    {
        // Retorna la propiedad con la instancia de mysqli
        return $this->conexion;
    }

    /*
        Método: cerrarConexion()
        Descripción: Cierra la conexión activa con la base de datos
        Parámetros: Ninguno
        Devuelve: void
    */
    public function cerrarConexion(): void
    {
        // Libera y cierra la conexión mysqli
        $this->conexion->close();
    }
}