<?php

namespace App\Repositories;

use App\Models\Producto;

/**
 * Contrato de acceso a los productos.
 *
 * La abstracción permite sustituir el almacenamiento JSON por otra fuente
 * sin modificar los controladores ni las vistas.
 */
interface ProductoRepositorio
{
    /**
     * Devuelve todos los productos.
     *
     * @return array<int, Producto>
     */
    public function todos(): array;

    /**
     * Busca un producto por su identificador.
     *
     * @param  int  $id
     * @return Producto|null
     */
    public function buscar(int $id): ?Producto;

    /**
     * Devuelve únicamente los productos sin stock.
     *
     * @return array<int, Producto>
     */
    public function agotados(): array;

    /**
     * Crea un producto y devuelve la instancia resultante.
     *
     * @param  array<string, mixed>  $datos
     * @return Producto
     */
    public function crear(array $datos): Producto;

    /**
     * Actualiza los campos indicados del producto.
     *
     * @param  int  $id
     * @param  array<string, mixed>  $datos
     * @return void
     */
    public function actualizar(int $id, array $datos): void;

    /**
     * Elimina el producto indicado.
     *
     * @param  int  $id
     * @return void
     */
    public function eliminar(int $id): void;
}
