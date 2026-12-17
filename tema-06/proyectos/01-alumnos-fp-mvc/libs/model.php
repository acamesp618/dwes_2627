<?php
declare(strict_types=1);

/** Modelo base. La conexión a la base de datos es perezosa: sólo se abre al usarla. */
class Model
{
    protected function db(): PDO
    {
        return Database::getInstance()->connect();
    }
}
