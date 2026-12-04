<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ShiftCloseRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        return [
            'counted_cash_cents' => ['required', 'integer', 'min:0', 'max:1000000000'],
            'manager_pin' => ['nullable', 'digits_between:4,8'],
        ];
    }
}
