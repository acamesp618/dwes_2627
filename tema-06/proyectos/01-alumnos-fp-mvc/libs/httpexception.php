<?php
declare(strict_types=1);

/** Excepción con código HTTP asociado (404, 405, 500...). */
class HttpException extends Exception
{
    public function __construct(string $mensaje = '', int $codigo = 500, ?Throwable $previo = null)
    {
        parent::__construct($mensaje, $codigo, $previo);
    }
}
