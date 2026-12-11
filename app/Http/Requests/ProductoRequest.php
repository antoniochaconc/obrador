<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ProductoRequest extends FormRequest
{
    /** La zona administrativa ya está protegida por el middleware role:admin. */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, array<int, string>>
     */
    public function rules(): array
    {
        return [
            'nombre' => ['required', 'string', 'max:120'],
            'categoria' => ['required', 'string', 'max:120'],
            'precio' => ['required', 'numeric', 'min:0', 'max:999.99'],
            'stock' => ['required', 'integer', 'min:0'],
            'peso_g' => ['required', 'integer', 'min:1'],
        ];
    }
}
