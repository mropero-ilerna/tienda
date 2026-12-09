<?php

namespace App\Repositories;

use App\Models\Producto;
use JsonException;
use RuntimeException;

/**
 * Repositorio de productos basado en un archivo JSON.
 *
 * Se utiliza el sistema de archivos para cumplir el requisito de no emplear
 * base de datos. La ruta es configurable para poder aislar las pruebas en
 * archivos temporales.
 */
final class JsonProductoRepositorio implements ProductoRepositorio
{
    /**
     * Catálogo que se genera automáticamente la primera vez que se usa el
     * repositorio. Los identificadores coinciden con las imágenes públicas.
     */
    private const INICIALES = [
        ['id' => 1, 'nombre' => 'Mantecados de canela', 'categoria' => 'Mantecado', 'precio' => 4.50, 'stock' => 12, 'peso_g' => 300],
        ['id' => 2, 'nombre' => 'Mantecados de limón', 'categoria' => 'Mantecado', 'precio' => 4.50, 'stock' => 9, 'peso_g' => 300],
        ['id' => 3, 'nombre' => 'Hojaldrinas de cabello de ángel', 'categoria' => 'Hojaldrina', 'precio' => 3.90, 'stock' => 6, 'peso_g' => 250],
        ['id' => 4, 'nombre' => 'Polvorones de almendra', 'categoria' => 'Polvorón', 'precio' => 5.20, 'stock' => 0, 'peso_g' => 350],
        ['id' => 5, 'nombre' => 'Bombones de chocolate negro', 'categoria' => 'Bombón', 'precio' => 8.50, 'stock' => 5, 'peso_g' => 200],
        ['id' => 6, 'nombre' => 'Bombones con licor', 'categoria' => 'Bombón', 'precio' => 11.90, 'stock' => 2, 'peso_g' => 200],
        ['id' => 7, 'nombre' => 'Turrón de Jijona', 'categoria' => 'Turrón', 'precio' => 6.90, 'stock' => 10, 'peso_g' => 250],
        ['id' => 8, 'nombre' => 'Roscos de vino', 'categoria' => 'Rosco', 'precio' => 3.50, 'stock' => 15, 'peso_g' => 400],
    ];

    private readonly string $ruta;

    /**
     * @param  string|null  $ruta  Ruta del JSON; por defecto, storage/app/productos.json.
     */
    public function __construct(?string $ruta = null)
    {
        $this->ruta = $ruta ?? storage_path('app/productos.json');
    }

    /**
     * Devuelve todos los productos del archivo JSON.
     *
     * @return array<int, Producto>
     */
    public function todos(): array
    {
        return array_map(
            static fn (array $fila): Producto => Producto::desdeArray($fila),
            $this->cargar(),
        );
    }

    /**
     * Busca un producto por su identificador.
     *
     * @param  int  $id
     * @return Producto|null
     */
    public function buscar(int $id): ?Producto
    {
        foreach ($this->cargar() as $fila) {
            if ((int) $fila['id'] === $id) {
                return Producto::desdeArray($fila);
            }
        }

        return null;
    }

    /**
     * Devuelve los productos que no tienen stock.
     *
     * @return array<int, Producto>
     */
    public function agotados(): array
    {
        return array_values(array_filter(
            $this->todos(),
            static fn (Producto $producto): bool => $producto->estaAgotado(),
        ));
    }

    /**
     * Crea un producto con el siguiente identificador disponible.
     *
     * @param  array<string, mixed>  $datos
     * @return Producto
     */
    public function crear(array $datos): Producto
    {
        $filas = $this->cargar();
        $ids = array_map(static fn (array $fila): int => (int) $fila['id'], $filas);
        $nuevoId = $ids === [] ? 1 : max($ids) + 1;

        $fila = [
            'id' => $nuevoId,
            'nombre' => (string) $datos['nombre'],
            'categoria' => (string) $datos['categoria'],
            'precio' => (float) $datos['precio'],
            'stock' => (int) $datos['stock'],
            'peso_g' => (int) $datos['peso_g'],
        ];

        $filas[] = $fila;
        $this->guardar($filas);

        return Producto::desdeArray($fila);
    }

    /**
     * Actualiza únicamente los campos recibidos del producto indicado.
     *
     * @param  int  $id
     * @param  array<string, mixed>  $datos
     * @return void
     */
    public function actualizar(int $id, array $datos): void
    {
        $filas = $this->cargar();
        $modificado = false;

        foreach ($filas as &$fila) {
            if ((int) $fila['id'] !== $id) {
                continue;
            }

            // Solo se tocan los campos enviados: así una edición parcial no
            // borra accidentalmente el nombre, la categoría o el peso.
            foreach (['nombre', 'categoria', 'precio', 'stock', 'peso_g'] as $campo) {
                if (! array_key_exists($campo, $datos)) {
                    continue;
                }

                $fila[$campo] = match ($campo) {
                    'precio' => (float) $datos[$campo],
                    'stock', 'peso_g' => (int) $datos[$campo],
                    default => (string) $datos[$campo],
                };
            }

            $modificado = true;
            break;
        }

        unset($fila);

        if ($modificado) {
            $this->guardar($filas);
        }
    }

    /**
     * Elimina el producto indicado y guarda el archivo.
     *
     * @param  int  $id
     * @return void
     */
    public function eliminar(int $id): void
    {
        $filas = array_values(array_filter(
            $this->cargar(),
            static fn (array $fila): bool => (int) $fila['id'] !== $id,
        ));

        $this->guardar($filas);
    }

    /**
     * Carga las filas del archivo JSON y crea el catálogo inicial si no existe.
     *
     * @return array<int, array<string, mixed>>
     *
     * @throws JsonException Si el archivo contiene un JSON inválido.
     * @throws RuntimeException Si no se puede leer el archivo.
     */
    private function cargar(): array
    {
        if (! is_file($this->ruta)) {
            $this->guardar(self::INICIALES);

            return self::INICIALES;
        }

        $contenido = file_get_contents($this->ruta);

        if ($contenido === false) {
            throw new RuntimeException("No se pudo leer el archivo de productos: {$this->ruta}");
        }

        $filas = json_decode($contenido, true, 512, JSON_THROW_ON_ERROR);

        return is_array($filas) ? $filas : [];
    }

    /**
     * Persiste las filas en el archivo JSON.
     *
     * @param  array<int, array<string, mixed>>  $filas
     *
     * @throws JsonException Si no se pueden codificar los datos.
     * @throws RuntimeException Si no se puede escribir el archivo.
     */
    private function guardar(array $filas): void
    {
        $directorio = dirname($this->ruta);

        if (! is_dir($directorio) && ! mkdir($directorio, 0777, true) && ! is_dir($directorio)) {
            throw new RuntimeException("No se pudo crear el directorio de productos: {$directorio}");
        }

        $json = json_encode(
            $filas,
            JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR,
        );

        // LOCK_EX evita que dos peticiones simultáneas dejen un JSON truncado.
        if (file_put_contents($this->ruta, $json, LOCK_EX) === false) {
            throw new RuntimeException("No se pudo escribir el archivo de productos: {$this->ruta}");
        }
    }
}
