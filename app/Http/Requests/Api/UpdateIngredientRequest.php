<?php

namespace App\Http\Requests\Api;

use App\Models\Ingredient;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateIngredientRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['sometimes', 'required', 'string', 'max:120'],
            'category' => ['sometimes', 'required', 'string', 'max:80'],
            'stock' => ['sometimes', 'required', 'numeric', 'min:0'],
            'unit' => ['sometimes', 'required', Rule::in(Ingredient::UNITS)],
            'price' => ['sometimes', 'required', 'numeric', 'min:0'],
            'description' => ['nullable', 'string', 'max:1000'],
            'status' => ['sometimes', 'required', 'in:available,unavailable'],
        ];
    }

    public function messages(): array
    {
        return [
            'stock.numeric' => 'Stok harus berupa angka.',
            'stock.min' => 'Stok tidak boleh negatif.',
            'unit.in' => 'Satuan harus gram, kilogram, ml, liter, atau pcs.',
            'price.numeric' => 'Harga harus berupa angka.',
            'price.min' => 'Harga tidak boleh negatif.',
            'description.max' => 'Deskripsi maksimal 1000 karakter.',
            'status.in' => 'Status harus available atau unavailable.',
        ];
    }
}
