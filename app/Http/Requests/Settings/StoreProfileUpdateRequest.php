<?php

namespace App\Http\Requests\Settings;

use Illuminate\Foundation\Http\FormRequest;

class StoreProfileUpdateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('settings.store-profile') ?? false;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:160'],
            'address' => ['required', 'string', 'max:1000'],
            'operation_started_at' => ['required', 'date_format:Y-m-d', 'before_or_equal:today'],
            'owner_name' => ['required', 'string', 'max:160'],
        ];
    }
}
