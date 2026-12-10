<?php

namespace App\Models;

/**
 * Producto del obrador.
 *
 * Es un objeto de dominio inmutable: toda modificación se realiza en el
 * repositorio y se devuelve una nueva instancia al leer el almacenamiento.
 */
final class Producto
{
    /**
     * Crea un producto con todos sus datos de dominio.
     *
     * @param  int  $id  Identificador interno del producto.
     * @param  string  $nombre  Nombre comercial.
     * @param  string  $categoria  Categoría del dulce navideño.
     * @param  float  $precio  Precio unitario en euros.
     * @param  int  $stock  Unidades disponibles.
     * @param  int  $pesoG  Peso del producto en gramos.
     */
    public function __construct(
        public readonly int $id,
        public readonly string $nombre,
        public readonly string $categoria,
        public readonly float $precio,
        public readonly int $stock,
        public readonly int $pesoG,
    ) {}

    /**
     * Construye un producto a partir de una fila del repositorio JSON.
     *
     * @param  array<string, mixed>  $fila
     * @return self
     */
    public static function desdeArray(array $fila): self
    {
        return new self(
            id: (int) $fila['id'],
            nombre: (string) $fila['nombre'],
            categoria: (string) $fila['categoria'],
            precio: (float) $fila['precio'],
            stock: (int) $fila['stock'],
            pesoG: (int) $fila['peso_g'],
        );
    }

    /**
     * Devuelve la ruta relativa de la imagen del producto.
     *
     * Se comprueba el sistema de archivos para no generar enlaces rotos si
     * algún producto nuevo no tiene una imagen propia.
     *
     * @return string
     */
    public function imagen(): string
    {
        $ruta = "img/product-{$this->id}.svg";

        return file_exists(public_path($ruta)) ? $ruta : 'img/product-1.svg';
    }

    /**
     * Devuelve el precio con formato español (coma decimal y símbolo €).
     *
     * @return string
     */
    public function precioFormateado(): string
    {
        return number_format($this->precio, 2, ',', '.').' €';
    }

    /**
     * Indica si el producto no tiene unidades disponibles.
     *
     * @return bool
     */
    public function estaAgotado(): bool
    {
        return $this->stock <= 0;
    }
}
