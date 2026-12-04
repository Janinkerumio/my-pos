<?php

return [
    'demo_data' => (bool) env('POS_DEMO_DATA', false),
    'default_tax_inclusive' => (bool) env('POS_DEFAULT_TAX_INCLUSIVE', true),
    'shift_variance_limit_cents' => (int) env('POS_SHIFT_VARIANCE_LIMIT_CENTS', 10000),
    'super_admin_role' => 'super-admin',
];
