<?php

declare(strict_types=1);

/**
 * Entidad Producto sin encapsulamiento.
 * Las etiquetas se gestionan por separado como array de IDs en el modelo/controladores.
 */
class Producto
{
    public ?int $id = null;
    public ?string $nombre = null;
    public ?string $descripcion = null;
    public ?float $precio = null;
    public ?int $stock = null;
    public ?int $categoria_id = null;

    /**
     * Usa ?? para no sobrescribir propiedades ya hidratadas por PDO::FETCH_CLASS.
     */
    public function __construct(
        ?int $id = null,
        ?string $nombre = null,
        ?string $descripcion = null,
        ?float $precio = null,
        ?int $stock = null,
        ?int $categoria_id = null
    ) {
        $this->id = $id ?? $this->id;
        $this->nombre = $nombre ?? $this->nombre;
        $this->descripcion = $descripcion ?? $this->descripcion;
        $this->precio = $precio ?? $this->precio;
        $this->stock = $stock ?? $this->stock;
        $this->categoria_id = $categoria_id ?? $this->categoria_id;
    }
}