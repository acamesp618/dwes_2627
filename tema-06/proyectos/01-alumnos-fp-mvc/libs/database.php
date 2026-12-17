<?php
declare(strict_types=1);

/** Conexión PDO única (singleton) y creada sólo cuando se necesita. */
class Database
{
    private static ?Database $instancia = null;
    private ?PDO $pdo = null;

    private function __construct() {}

    public static function getInstance(): Database
    {
        return self::$instancia ??= new Database();
    }

    public function connect(): PDO
    {
        if ($this->pdo === null) {
            $dsn = 'mysql:host=' . HOST . ';dbname=' . DB . ';charset=' . CHARSET;

            try {
                $this->pdo = new PDO($dsn, USER, PASSWORD, [
                    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES   => false,
                ]);
            } catch (PDOException $e) {
                // No se propaga el mensaje original: podría revelar usuario/host
                throw new HttpException(
                    DEBUG ? 'Error de conexión: ' . $e->getMessage() : 'No se pudo conectar con la base de datos.',
                    500,
                    $e
                );
            }
        }

        return $this->pdo;
    }
}
