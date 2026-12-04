<?php

return [
    'super_admin_role' => 'super-admin',

    'modules' => [
        'pos' => ['access', 'hold'],
        'sales' => ['view', 'view-all', 'void', 'refund', 'reprint'],
        'products' => ['view', 'manage'],
        'inventory' => ['view', 'adjust'],
        'shifts' => ['manage', 'cash-movement', 'approve-variance', 'view-all'],
        'reports' => ['view', 'export'],
        'users' => ['view', 'manage'],
        'masterfile' => ['view', 'manage', 'taxes'],
        'settings' => ['store-profile'],
    ],

    'roles' => [
        'super-admin' => '*',
        'manager' => [
            'pos.access', 'pos.hold', 'sales.view-all', 'sales.void', 'sales.refund', 'sales.reprint',
            'shifts.manage', 'shifts.cash-movement', 'shifts.approve-variance', 'shifts.view-all',
            'products.view', 'inventory.view', 'reports.view',
            'settings.store-profile',
        ],
        'cashier' => ['pos.access', 'pos.hold', 'sales.view', 'sales.reprint', 'shifts.manage', 'shifts.cash-movement'],
        'inventory-personnel' => ['products.view', 'products.manage', 'inventory.view', 'inventory.adjust'],
        'staff' => ['sales.view-all', 'products.view', 'inventory.view', 'reports.view'],
    ],

    'landing' => [
        'reports.view' => 'app.dashboard',
        'pos.access' => 'app.pos',
        'products.manage' => 'app.products',
        'sales.view' => 'app.sales',
    ],
];
