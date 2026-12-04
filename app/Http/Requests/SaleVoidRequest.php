<?php

namespace App\Http\Requests;

use App\Models\Sale;
use Illuminate\Foundation\Http\FormRequest;

class SaleVoidRequest extends FormRequest
{
    public function authorize(): bool
    {
        $sale = $this->route('sale');

        return $sale instanceof Sale && ($this->user()?->can('sales.view-all') || $sale->user_id === $this->user()?->id);
    }

    public function rules(): array
    {
        return [
            'reason_id' => ['nullable', 'integer', 'exists:reasons,id'],
            'reason' => ['required', 'string', 'max:255'],
            'manager_pin' => ['required', 'digits_between:4,8'],
        ];
    }
}
