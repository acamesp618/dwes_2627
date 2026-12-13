<?php

/*
    Clase: Producto
    Descripción: Entidad que representa un registro de la tabla productos (sin encapsulamiento)
    Propiedades públicas:
        - $id (?int): Identificador único del producto
        - $nombre (?string): Nombre del producto
        - $descripcion (?string): Descripción detallada
        - $precio (?float): Precio unitario
        - $stock (?int): Unidades disponibles
        - $categoria_id (?int): Identificador de la categoría asociada
*/

Class Producto {

   // Propiedades públicas inicializadas a null por defecto
   public ?int $id = null;
    public ?string $nombre = null;
    public ?string $descripcion = null;
    public ?float $precio = null;
    public ?int $stock = null;
    public ?int $categoria_id = null;

    /*
        Método: __construct()
        Descripción: Inicializa las propiedades del producto conservando los valores previos si los argumentos son null (compatible con fetch_object)
        Parámetros:
            - $id (?int): ID del producto (opcional, por defecto null)
            - $nombre (?string): Nombre del producto (opcional, por defecto null)
            - $descripcion (?string): Descripción del producto (opcional, por defecto null)
            - $precio (?float): Precio del producto (opcional, por defecto null)
            - $stock (?int): Stock disponible (opcional, por defecto null)
            - $categoria_id (?int): ID de la categoría (opcional, por defecto null)
        Devuelve: void
    */
    public function __construct(

        ?int $id = null,
        ?string $nombre = null,
        ?string $descripcion = null,
        ?float $precio = null,
        ?int $stock = null,
        ?int $categoria_id = null

    ) {

        // Asigna cada parámetro o mantiene el valor actual si ya fue hidratado por PDO (FETCH_CLASS)
        $this->id = $id ?? $this->id;
        $this->nombre = $nombre ?? $this->nombre;
        $this->descripcion = $descripcion ?? $this->descripcion;
        $this->precio = $precio ?? $this->precio;
        $this->stock = $stock ?? $this->stock;
        $this->categoria_id = $categoria_id ?? $this->categoria_id;

    }
}