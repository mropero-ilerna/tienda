<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Valida la edición parcial de precio y stock (función A3).
 *
 * Se usa un Form Request específico para no exigir de nuevo los campos que
 * no se modifican en esta pantalla.
 */
final class ActualizarProductoRequest extends FormRequest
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
     * Reglas de validación para actualizar precio y stock.
     *
     * @return array<string, array<int, string>>
     */
    public function rules(): array
    {
        return [
            'precio' => ['required', 'numeric', 'min:0', 'max:999.99'],
            'stock' => ['required', 'integer', 'min:0'],
        ];
    }
}
