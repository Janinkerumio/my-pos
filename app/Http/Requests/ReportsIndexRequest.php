<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ReportsIndexRequest extends FormRequest
{
    public function authorize(): bool
    {
        $user = $this->user();

        return $user && ($user->can('reports.view') || $user->can('reports.export'));
    }

    public function rules(): array
    {
        return [
            'report' => ['nullable', 'string', Rule::in([
                'sales_by_cashier', 'sales_by_date', 'sales_by_item',
                'stock_movements', 'transactions', 'shifts',
            ])],
            'from' => ['nullable', 'date_format:Y-m-d'],
            'to' => ['nullable', 'date_format:Y-m-d', 'after_or_equal:from'],
            'cashier_page' => ['nullable', 'integer', 'min:1'],
            'date_page' => ['nullable', 'integer', 'min:1'],
            'item_page' => ['nullable', 'integer', 'min:1'],
            'movement_page' => ['nullable', 'integer', 'min:1'],
            'payment_page' => ['nullable', 'integer', 'min:1'],
            'shift_page' => ['nullable', 'integer', 'min:1'],
        ];
    }
}
