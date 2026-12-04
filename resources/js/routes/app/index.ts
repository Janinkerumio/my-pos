import { queryParams, type RouteQueryOptions, type RouteDefinition, type RouteFormDefinition } from './../../wayfinder'
import salesF8b092 from './sales'
import reports3613d0 from './reports'
/**
* @see \App\Http\Controllers\DashboardController::dashboard
 * @see app/Http/Controllers/DashboardController.php:12
 * @route '/dashboard'
 */
export const dashboard = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: dashboard.url(options),
    method: 'get',
})

dashboard.definition = {
    methods: ["get","head"],
    url: '/dashboard',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\DashboardController::dashboard
 * @see app/Http/Controllers/DashboardController.php:12
 * @route '/dashboard'
 */
dashboard.url = (options?: RouteQueryOptions) => {
    return dashboard.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\DashboardController::dashboard
 * @see app/Http/Controllers/DashboardController.php:12
 * @route '/dashboard'
 */
dashboard.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: dashboard.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\DashboardController::dashboard
 * @see app/Http/Controllers/DashboardController.php:12
 * @route '/dashboard'
 */
dashboard.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: dashboard.url(options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\DashboardController::dashboard
 * @see app/Http/Controllers/DashboardController.php:12
 * @route '/dashboard'
 */
    const dashboardForm = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: dashboard.url(options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\DashboardController::dashboard
 * @see app/Http/Controllers/DashboardController.php:12
 * @route '/dashboard'
 */
        dashboardForm.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: dashboard.url(options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\DashboardController::dashboard
 * @see app/Http/Controllers/DashboardController.php:12
 * @route '/dashboard'
 */
        dashboardForm.head = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: dashboard.url({
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'HEAD',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'get',
        })
    
    dashboard.form = dashboardForm
/**
* @see \App\Http\Controllers\PosController::pos
 * @see app/Http/Controllers/PosController.php:12
 * @route '/pos'
 */
export const pos = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: pos.url(options),
    method: 'get',
})

pos.definition = {
    methods: ["get","head"],
    url: '/pos',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\PosController::pos
 * @see app/Http/Controllers/PosController.php:12
 * @route '/pos'
 */
pos.url = (options?: RouteQueryOptions) => {
    return pos.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\PosController::pos
 * @see app/Http/Controllers/PosController.php:12
 * @route '/pos'
 */
pos.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: pos.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\PosController::pos
 * @see app/Http/Controllers/PosController.php:12
 * @route '/pos'
 */
pos.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: pos.url(options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\PosController::pos
 * @see app/Http/Controllers/PosController.php:12
 * @route '/pos'
 */
    const posForm = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: pos.url(options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\PosController::pos
 * @see app/Http/Controllers/PosController.php:12
 * @route '/pos'
 */
        posForm.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: pos.url(options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\PosController::pos
 * @see app/Http/Controllers/PosController.php:12
 * @route '/pos'
 */
        posForm.head = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: pos.url({
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'HEAD',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'get',
        })
    
    pos.form = posForm
/**
* @see \App\Http\Controllers\SalesController::sales
 * @see app/Http/Controllers/SalesController.php:14
 * @route '/sales'
 */
export const sales = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: sales.url(options),
    method: 'get',
})

sales.definition = {
    methods: ["get","head"],
    url: '/sales',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\SalesController::sales
 * @see app/Http/Controllers/SalesController.php:14
 * @route '/sales'
 */
sales.url = (options?: RouteQueryOptions) => {
    return sales.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\SalesController::sales
 * @see app/Http/Controllers/SalesController.php:14
 * @route '/sales'
 */
sales.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: sales.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\SalesController::sales
 * @see app/Http/Controllers/SalesController.php:14
 * @route '/sales'
 */
sales.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: sales.url(options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\SalesController::sales
 * @see app/Http/Controllers/SalesController.php:14
 * @route '/sales'
 */
    const salesForm = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: sales.url(options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\SalesController::sales
 * @see app/Http/Controllers/SalesController.php:14
 * @route '/sales'
 */
        salesForm.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: sales.url(options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\SalesController::sales
 * @see app/Http/Controllers/SalesController.php:14
 * @route '/sales'
 */
        salesForm.head = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: sales.url({
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'HEAD',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'get',
        })
    
    sales.form = salesForm
/**
* @see \App\Http\Controllers\ProductsController::products
 * @see app/Http/Controllers/ProductsController.php:15
 * @route '/products'
 */
export const products = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: products.url(options),
    method: 'get',
})

products.definition = {
    methods: ["get","head"],
    url: '/products',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\ProductsController::products
 * @see app/Http/Controllers/ProductsController.php:15
 * @route '/products'
 */
products.url = (options?: RouteQueryOptions) => {
    return products.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\ProductsController::products
 * @see app/Http/Controllers/ProductsController.php:15
 * @route '/products'
 */
products.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: products.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\ProductsController::products
 * @see app/Http/Controllers/ProductsController.php:15
 * @route '/products'
 */
products.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: products.url(options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\ProductsController::products
 * @see app/Http/Controllers/ProductsController.php:15
 * @route '/products'
 */
    const productsForm = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: products.url(options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\ProductsController::products
 * @see app/Http/Controllers/ProductsController.php:15
 * @route '/products'
 */
        productsForm.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: products.url(options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\ProductsController::products
 * @see app/Http/Controllers/ProductsController.php:15
 * @route '/products'
 */
        productsForm.head = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: products.url({
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'HEAD',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'get',
        })
    
    products.form = productsForm
/**
* @see \App\Http\Controllers\InventoryController::inventory
 * @see app/Http/Controllers/InventoryController.php:20
 * @route '/inventory'
 */
export const inventory = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: inventory.url(options),
    method: 'get',
})

inventory.definition = {
    methods: ["get","head"],
    url: '/inventory',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\InventoryController::inventory
 * @see app/Http/Controllers/InventoryController.php:20
 * @route '/inventory'
 */
inventory.url = (options?: RouteQueryOptions) => {
    return inventory.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\InventoryController::inventory
 * @see app/Http/Controllers/InventoryController.php:20
 * @route '/inventory'
 */
inventory.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: inventory.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\InventoryController::inventory
 * @see app/Http/Controllers/InventoryController.php:20
 * @route '/inventory'
 */
inventory.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: inventory.url(options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\InventoryController::inventory
 * @see app/Http/Controllers/InventoryController.php:20
 * @route '/inventory'
 */
    const inventoryForm = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: inventory.url(options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\InventoryController::inventory
 * @see app/Http/Controllers/InventoryController.php:20
 * @route '/inventory'
 */
        inventoryForm.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: inventory.url(options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\InventoryController::inventory
 * @see app/Http/Controllers/InventoryController.php:20
 * @route '/inventory'
 */
        inventoryForm.head = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: inventory.url({
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'HEAD',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'get',
        })
    
    inventory.form = inventoryForm
/**
* @see \App\Http\Controllers\ShiftsController::shifts
 * @see app/Http/Controllers/ShiftsController.php:12
 * @route '/shifts'
 */
export const shifts = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: shifts.url(options),
    method: 'get',
})

shifts.definition = {
    methods: ["get","head"],
    url: '/shifts',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\ShiftsController::shifts
 * @see app/Http/Controllers/ShiftsController.php:12
 * @route '/shifts'
 */
shifts.url = (options?: RouteQueryOptions) => {
    return shifts.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\ShiftsController::shifts
 * @see app/Http/Controllers/ShiftsController.php:12
 * @route '/shifts'
 */
shifts.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: shifts.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\ShiftsController::shifts
 * @see app/Http/Controllers/ShiftsController.php:12
 * @route '/shifts'
 */
shifts.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: shifts.url(options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\ShiftsController::shifts
 * @see app/Http/Controllers/ShiftsController.php:12
 * @route '/shifts'
 */
    const shiftsForm = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: shifts.url(options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\ShiftsController::shifts
 * @see app/Http/Controllers/ShiftsController.php:12
 * @route '/shifts'
 */
        shiftsForm.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: shifts.url(options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\ShiftsController::shifts
 * @see app/Http/Controllers/ShiftsController.php:12
 * @route '/shifts'
 */
        shiftsForm.head = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: shifts.url({
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'HEAD',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'get',
        })
    
    shifts.form = shiftsForm
/**
* @see \App\Http\Controllers\ReportsController::reports
 * @see app/Http/Controllers/ReportsController.php:14
 * @route '/reports'
 */
export const reports = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: reports.url(options),
    method: 'get',
})

reports.definition = {
    methods: ["get","head"],
    url: '/reports',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\ReportsController::reports
 * @see app/Http/Controllers/ReportsController.php:14
 * @route '/reports'
 */
reports.url = (options?: RouteQueryOptions) => {
    return reports.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\ReportsController::reports
 * @see app/Http/Controllers/ReportsController.php:14
 * @route '/reports'
 */
reports.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: reports.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\ReportsController::reports
 * @see app/Http/Controllers/ReportsController.php:14
 * @route '/reports'
 */
reports.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: reports.url(options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\ReportsController::reports
 * @see app/Http/Controllers/ReportsController.php:14
 * @route '/reports'
 */
    const reportsForm = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: reports.url(options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\ReportsController::reports
 * @see app/Http/Controllers/ReportsController.php:14
 * @route '/reports'
 */
        reportsForm.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: reports.url(options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\ReportsController::reports
 * @see app/Http/Controllers/ReportsController.php:14
 * @route '/reports'
 */
        reportsForm.head = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: reports.url({
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'HEAD',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'get',
        })
    
    reports.form = reportsForm
/**
* @see \App\Http\Controllers\UsersController::users
 * @see app/Http/Controllers/UsersController.php:16
 * @route '/users'
 */
export const users = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: users.url(options),
    method: 'get',
})

users.definition = {
    methods: ["get","head"],
    url: '/users',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\UsersController::users
 * @see app/Http/Controllers/UsersController.php:16
 * @route '/users'
 */
users.url = (options?: RouteQueryOptions) => {
    return users.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\UsersController::users
 * @see app/Http/Controllers/UsersController.php:16
 * @route '/users'
 */
users.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: users.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\UsersController::users
 * @see app/Http/Controllers/UsersController.php:16
 * @route '/users'
 */
users.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: users.url(options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\UsersController::users
 * @see app/Http/Controllers/UsersController.php:16
 * @route '/users'
 */
    const usersForm = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: users.url(options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\UsersController::users
 * @see app/Http/Controllers/UsersController.php:16
 * @route '/users'
 */
        usersForm.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: users.url(options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\UsersController::users
 * @see app/Http/Controllers/UsersController.php:16
 * @route '/users'
 */
        usersForm.head = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: users.url({
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'HEAD',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'get',
        })
    
    users.form = usersForm
/**
* @see \App\Http\Controllers\MasterFileController::masterfile
 * @see app/Http/Controllers/MasterFileController.php:14
 * @route '/masterfile'
 */
export const masterfile = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: masterfile.url(options),
    method: 'get',
})

masterfile.definition = {
    methods: ["get","head"],
    url: '/masterfile',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\MasterFileController::masterfile
 * @see app/Http/Controllers/MasterFileController.php:14
 * @route '/masterfile'
 */
masterfile.url = (options?: RouteQueryOptions) => {
    return masterfile.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\MasterFileController::masterfile
 * @see app/Http/Controllers/MasterFileController.php:14
 * @route '/masterfile'
 */
masterfile.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: masterfile.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\MasterFileController::masterfile
 * @see app/Http/Controllers/MasterFileController.php:14
 * @route '/masterfile'
 */
masterfile.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: masterfile.url(options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\MasterFileController::masterfile
 * @see app/Http/Controllers/MasterFileController.php:14
 * @route '/masterfile'
 */
    const masterfileForm = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: masterfile.url(options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\MasterFileController::masterfile
 * @see app/Http/Controllers/MasterFileController.php:14
 * @route '/masterfile'
 */
        masterfileForm.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: masterfile.url(options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\MasterFileController::masterfile
 * @see app/Http/Controllers/MasterFileController.php:14
 * @route '/masterfile'
 */
        masterfileForm.head = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: masterfile.url({
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'HEAD',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'get',
        })
    
    masterfile.form = masterfileForm
/**
* @see \Inertia\Controller::__invoke
 * @see vendor/inertiajs/inertia-laravel/src/Controller.php:13
 * @route '/no-access'
 */
export const noAccess = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: noAccess.url(options),
    method: 'get',
})

noAccess.definition = {
    methods: ["get","head"],
    url: '/no-access',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \Inertia\Controller::__invoke
 * @see vendor/inertiajs/inertia-laravel/src/Controller.php:13
 * @route '/no-access'
 */
noAccess.url = (options?: RouteQueryOptions) => {
    return noAccess.definition.url + queryParams(options)
}

/**
* @see \Inertia\Controller::__invoke
 * @see vendor/inertiajs/inertia-laravel/src/Controller.php:13
 * @route '/no-access'
 */
noAccess.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: noAccess.url(options),
    method: 'get',
})
/**
* @see \Inertia\Controller::__invoke
 * @see vendor/inertiajs/inertia-laravel/src/Controller.php:13
 * @route '/no-access'
 */
noAccess.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: noAccess.url(options),
    method: 'head',
})

    /**
* @see \Inertia\Controller::__invoke
 * @see vendor/inertiajs/inertia-laravel/src/Controller.php:13
 * @route '/no-access'
 */
    const noAccessForm = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: noAccess.url(options),
        method: 'get',
    })

            /**
* @see \Inertia\Controller::__invoke
 * @see vendor/inertiajs/inertia-laravel/src/Controller.php:13
 * @route '/no-access'
 */
        noAccessForm.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: noAccess.url(options),
            method: 'get',
        })
            /**
* @see \Inertia\Controller::__invoke
 * @see vendor/inertiajs/inertia-laravel/src/Controller.php:13
 * @route '/no-access'
 */
        noAccessForm.head = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: noAccess.url({
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'HEAD',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'get',
        })
    
    noAccess.form = noAccessForm
const app = {
    dashboard: Object.assign(dashboard, dashboard),
pos: Object.assign(pos, pos),
sales: Object.assign(sales, salesF8b092),
products: Object.assign(products, products),
inventory: Object.assign(inventory, inventory),
shifts: Object.assign(shifts, shifts),
reports: Object.assign(reports, reports3613d0),
users: Object.assign(users, users),
masterfile: Object.assign(masterfile, masterfile),
noAccess: Object.assign(noAccess, noAccess),
}

export default app