<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Valida la creación completa de un producto desde el panel de administración.
 */
final class ProductoRequest extends FormRequest
{
    /**
     * El acceso ya está restringido por el middleware role:admin.
     *
     * @return bool
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Reglas de validación para dar de alta un producto.
     *
     * @return array<string, array<int, string>>
     */
    public function rules(): array
    {
        return [
            'nombre' => ['required', 'string', 'max:120'],
            'categoria' => ['required', 'string', 'max:80'],
            'precio' => ['required', 'numeric', 'min:0', 'max:999.99'],
            'stock' => ['required', 'integer', 'min:0'],
            'peso_g' => ['required', 'integer', 'min:1'],
        ];
    }
}
