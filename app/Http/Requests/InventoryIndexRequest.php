<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class InventoryIndexRequest extends FormRequest
{
    public function authorize(): bool
    {
        $user = $this->user();

        return $user && ($user->can('inventory.view') || $user->can('inventory.adjust'));
    }

    public function rules(): array
    {
        return ['search' => ['nullable', 'string', 'max:120']];
    }
}
