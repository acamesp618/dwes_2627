<?php

/**
 * Modelo de productos (datos en memoria para la demo; ver alumno.model.php
 * para el patrón de acceso a base de datos con PDO).
 */
class productoModel extends Model
{
    private array $productos = [
        1 => ['id' => 1, 'nombre' => 'Teclado',  'precio' => 24.90],
        2 => ['id' => 2, 'nombre' => 'Ratón',    'precio' => 12.50],
        3 => ['id' => 3, 'nombre' => 'Monitor',  'precio' => 149.00],
    ];

    public function listar(): array
    {
        return array_values($this->productos);
    }

    public function obtener(int $id): ?array
    {
        return $this->productos[$id] ?? null;
    }

    public function eliminar(int $id): bool
    {
        return isset($this->productos[$id]);
    }
}
