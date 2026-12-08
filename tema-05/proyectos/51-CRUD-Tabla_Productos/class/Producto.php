<?php

declare(strict_types=1);

/*
    Clase: Producto
    Modalidad: Sin encapsulamiento
    
    Atributos (públicos):

        - id (int unsigned)
        - nombre (string)
        - descripcion (string)
        - precio (decimal)
        - stock (int)
        - categoria_id (int)
    
    Métodos: 
        - construct()
*/

class Producto
{
    public ?int $id = null;
    public ?string $nombre = null;
    public ?string $descripcion = null;
    public ?float $precio = null;
    public ?int $stock = null;
    public ?int $categoria_id = null;

    public function __construct(
        ?int $id = null,
        ?string $nombre = null,
        ?string $descripcion = null,
        ?float $precio = null,
        ?int $stock = null,
        ?int $categoria_id = null
    ) {
        if (func_num_args() > 0) {
            $this->id = $id;
            $this->nombre = $nombre;
            $this->descripcion = $descripcion;
            $this->precio = $precio;
            $this->stock = $stock;
            $this->categoria_id = $categoria_id;
        }
    }
}