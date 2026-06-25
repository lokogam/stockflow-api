<?php

namespace App\Http\Requests\Product;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateProductRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:180'],
            'unit_of_measure' => ['required', Rule::in(['Unidad', 'Display', 'Caja'])],
            'observations' => ['required', 'string'],
            'brand_id' => ['required', 'integer', 'exists:brands,id'],
            'inventory_quantity' => ['required', 'integer', 'min:0'],
        ];
    }
}
