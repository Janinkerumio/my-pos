<?php

namespace App\Http\Requests;

use App\Models\Product;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ProductDataRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('products.manage') ?? false;
    }

    public function rules(): array
    {
        $product = $this->route('product');

        return [
            'category_id' => ['nullable', 'integer', 'exists:categories,id'],
            'unit_id' => ['nullable', 'integer', 'exists:units,id'],
            'tax_id' => ['nullable', 'integer', 'exists:taxes,id'],
            'name' => ['required', 'string', 'max:160'],
            'barcode' => ['nullable', 'string', 'max:100', Rule::unique('products', 'barcode')->ignore($product instanceof Product ? $product->id : null)],
            'price_cents' => ['required', 'integer', 'min:0'],
            'track_stock' => ['required', 'boolean'],
            'stock' => ['required', 'numeric', 'min:0'],
        ];
    }
}
