<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ShiftCashMovementRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        return [
            'type' => ['required', 'in:cash_in,cash_out'],
            'amount_cents' => ['required', 'integer', 'min:1', 'max:1000000000'],
            'reason_id' => ['nullable', 'integer', 'exists:reasons,id'],
            'reason' => ['required', 'string', 'max:255'],
        ];
    }
}
