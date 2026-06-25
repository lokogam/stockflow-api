<?php

namespace App\Http\Requests\Brand;

use App\Models\Brand;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateBrandRequest extends FormRequest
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
        $brand = $this->route('brand');
        $brandId = $brand instanceof Brand ? $brand->id : (int) $brand;

        return [
            'name' => ['required', 'string', 'max:150'],
            'reference' => [
                'required',
                'string',
                'max:60',
                'alpha_dash',
                Rule::unique('brands', 'reference')->ignore($brandId),
            ],
        ];
    }
}
