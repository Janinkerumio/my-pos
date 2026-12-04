<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CheckoutRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        return [
            'client_uuid' => ['required', 'uuid'],
            'items' => ['required', 'array', 'min:1', 'max:100'],
            'items.*.product_id' => ['required', 'integer', 'distinct'],
            'items.*.quantity' => ['required', 'numeric', 'gt:0', 'max:100000'],
            'payment_method_id' => ['required_without:payments', 'nullable', 'integer'],
            'tendered_cents' => ['required_without:payments', 'nullable', 'integer', 'min:0', 'max:1000000000'],
            'payments' => ['required_without:payment_method_id', 'array', 'min:1', 'max:5'],
            'payments.*.payment_method_id' => ['required', 'integer'],
            'payments.*.amount_cents' => ['required', 'integer', 'min:1', 'max:1000000000'],
            'payments.*.reference' => ['nullable', 'string', 'max:120'],
        ];
    }
}
