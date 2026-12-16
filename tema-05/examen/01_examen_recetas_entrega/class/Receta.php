<?php

/*
    Clase: Receta
    Descripción: Entidad que representa un registro de la tabla recetas (sin encapsulamiento)
    Propiedades públicas:
        - $id (?int): Identificador único de la receta
        - $titulo (?string): Título de la receta
        - $descripcion (?string): Descripción de la receta
        - $tiempo_minutos (?int): Tiempo de preparación en minutos
        - $raciones (?int): Número de raciones
        - $dificultad (?string): facil, media o dificil
        - $categoria_id (?int): Identificador de la categoría asociada
*/

class Receta
{
    public ?int $id = null;
    public ?string $titulo = null;
    public ?string $descripcion = null;
    public ?int $tiempo_minutos = null;
    public ?int $raciones = null;
    public ?string $dificultad = null;
    public ?int $categoria_id = null;

    /*
        Método: __construct()
        Descripción: Inicializa las propiedades conservando los valores previos si los argumentos son null
                     (compatible con PDO::FETCH_CLASS)
    */
    public function __construct(
        ?int $id = null,
        ?string $titulo = null,
        ?string $descripcion = null,
        ?int $tiempo_minutos = null,
        ?int $raciones = null,
        ?string $dificultad = null,
        ?int $categoria_id = null
    ) {
        $this->id = $id ?? $this->id;
        $this->titulo = $titulo ?? $this->titulo;
        $this->descripcion = $descripcion ?? $this->descripcion;
        $this->tiempo_minutos = $tiempo_minutos ?? $this->tiempo_minutos;
        $this->raciones = $raciones ?? $this->raciones;
        $this->dificultad = $dificultad ?? $this->dificultad;
        $this->categoria_id = $categoria_id ?? $this->categoria_id;
    }
}
