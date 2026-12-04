<?php

use App\Models\Category;
use App\Models\PaymentMethod;
use App\Models\Reason;
use App\Models\Tax;
use App\Models\Unit;

return [
    'types' => [
        'payment-methods' => [
            'label' => 'Payment methods', 'permission' => 'masterfile.manage', 'model' => PaymentMethod::class,
            'fields' => [
                'name' => ['label' => 'Name', 'type' => 'text', 'unique' => true, 'rules' => ['required', 'string', 'max:100']],
                'code' => ['label' => 'Code', 'type' => 'text', 'unique' => true, 'rules' => ['required', 'alpha_dash', 'max:40']],
                'type' => ['label' => 'Type', 'type' => 'select', 'options' => ['cash', 'card', 'e_wallet', 'bank_transfer', 'other'], 'rules' => ['required', 'in:cash,card,e_wallet,bank_transfer,other']],
                'requires_reference' => ['label' => 'Reference required', 'type' => 'checkbox', 'rules' => ['boolean']],
                'opens_drawer' => ['label' => 'Opens cash drawer', 'type' => 'checkbox', 'rules' => ['boolean']],
                'sort_order' => ['label' => 'Sort order', 'type' => 'number', 'rules' => ['required', 'integer', 'min:0', 'max:9999']],
            ],
        ],
        'taxes' => [
            'label' => 'Taxes', 'permission' => 'masterfile.taxes', 'model' => Tax::class,
            'fields' => [
                'name' => ['label' => 'Name', 'type' => 'text', 'rules' => ['required', 'string', 'max:100']],
                'code' => ['label' => 'Code', 'type' => 'text', 'unique' => true, 'rules' => ['required', 'alpha_dash', 'max:40']],
                'type' => ['label' => 'Type', 'type' => 'select', 'options' => ['vat', 'vat_exempt', 'zero_rated', 'other'], 'rules' => ['required', 'in:vat,vat_exempt,zero_rated,other']],
                'rate_bps' => ['label' => 'Rate (basis points)', 'type' => 'number', 'rules' => ['required', 'integer', 'min:0', 'max:10000']],
                'is_inclusive' => ['label' => 'Price includes this tax', 'type' => 'checkbox', 'rules' => ['boolean']],
                'is_default' => ['label' => 'Default tax', 'type' => 'checkbox', 'rules' => ['boolean']],
            ],
        ],
        'categories' => [
            'label' => 'Categories', 'permission' => 'masterfile.manage', 'model' => Category::class,
            'fields' => ['name' => ['label' => 'Name', 'type' => 'text', 'unique' => true, 'rules' => ['required', 'string', 'max:100']]],
        ],
        'units' => [
            'label' => 'Units', 'permission' => 'masterfile.manage', 'model' => Unit::class,
            'fields' => [
                'name' => ['label' => 'Name', 'type' => 'text', 'unique' => true, 'rules' => ['required', 'string', 'max:80']],
                'abbreviation' => ['label' => 'Abbreviation', 'type' => 'text', 'unique' => true, 'rules' => ['required', 'string', 'max:20']],
            ],
        ],
        'reasons' => [
            'label' => 'Reasons', 'permission' => 'masterfile.manage', 'model' => Reason::class,
            'fields' => [
                'type' => ['label' => 'Reason type', 'type' => 'select', 'options' => ['void', 'refund', 'cash_in', 'cash_out', 'stock_adjustment'], 'rules' => ['required', 'in:void,refund,cash_in,cash_out,stock_adjustment']],
                'name' => ['label' => 'Name', 'type' => 'text', 'rules' => ['required', 'string', 'max:120']],
            ],
        ],
    ],
];
