<?php

// Activa el tipado estricto
declare(strict_types=1);

/*
    Clase: Conexion
    Descripción: Gestiona la conexión a la base de datos mediante PDO
    Notas:
        - El DSN (Data Source Name) indica driver, host, base de datos, charset y puerto.
        - Si falla la conexión, PDO lanza PDOException; se captura y se relanza como
          RuntimeException (con la original como "previous") para no exponer credenciales
          en el mensaje que ve el usuario.
*/
class Conexion
{
    // Constantes privadas con las credenciales de conexión
    private const HOST = DB_HOST;
    private const USUARIO = DB_USER;
    private const PASSWORD = DB_PASS;
    private const BASE_DATOS = DB_NAME;
    private const PUERTO = DB_PORT; 
    private const CODIFICACION = DB_CHARSET;

    // Instancia activa de la conexión PDO
    private PDO $conexion;

    // Configuro el dsn para la conexión PDO
    private string $dsn = 'mysql:host=' . self::HOST . ';dbname=' . self::BASE_DATOS . ';charset=' . self::CODIFICACION . ';port=' . self::PUERTO;

    // Defino el array de opciones para la conexión PDO
    private array $opciones = [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, // Lanza excepciones en caso de error
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC, // Devuelve resultados como arrays asociativos
        PDO::ATTR_EMULATE_PREPARES => false, // Prepares reales en el servidor MySQL (más seguro y respeta tipos)
    ];

    public function __construct()
    {
        try {
            // Crea la instancia PDO y abre la conexión con el servidor MySQL
            $this->conexion = new PDO($this->dsn, self::USUARIO, self::PASSWORD, $this->opciones);
        } catch (PDOException $e) {
            // Conserva el error original como causa sin exponer detalles internos aquí
            throw new RuntimeException('No se pudo conectar con la base de datos.', 0, $e);
        }
    }

    // Método para obtener la instancia de la conexión PDO
    public function getConexion(): PDO
    {
        return $this->conexion;
    }

   
}
