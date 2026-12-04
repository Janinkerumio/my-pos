import { queryParams, type RouteQueryOptions, type RouteDefinition, type RouteFormDefinition, applyUrlDefaults } from './../../../wayfinder'
/**
* @see \App\Http\Controllers\CheckoutController::checkout
 * @see app/Http/Controllers/CheckoutController.php:11
 * @route '/api/sales/checkout'
 */
export const checkout = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: checkout.url(options),
    method: 'post',
})

checkout.definition = {
    methods: ["post"],
    url: '/api/sales/checkout',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\CheckoutController::checkout
 * @see app/Http/Controllers/CheckoutController.php:11
 * @route '/api/sales/checkout'
 */
checkout.url = (options?: RouteQueryOptions) => {
    return checkout.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\CheckoutController::checkout
 * @see app/Http/Controllers/CheckoutController.php:11
 * @route '/api/sales/checkout'
 */
checkout.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: checkout.url(options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\CheckoutController::checkout
 * @see app/Http/Controllers/CheckoutController.php:11
 * @route '/api/sales/checkout'
 */
    const checkoutForm = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: checkout.url(options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\CheckoutController::checkout
 * @see app/Http/Controllers/CheckoutController.php:11
 * @route '/api/sales/checkout'
 */
        checkoutForm.post = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: checkout.url(options),
            method: 'post',
        })
    
    checkout.form = checkoutForm
/**
* @see \App\Http\Controllers\HeldSaleController::held
 * @see app/Http/Controllers/HeldSaleController.php:13
 * @route '/api/sales/held'
 */
export const held = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: held.url(options),
    method: 'get',
})

held.definition = {
    methods: ["get","head"],
    url: '/api/sales/held',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\HeldSaleController::held
 * @see app/Http/Controllers/HeldSaleController.php:13
 * @route '/api/sales/held'
 */
held.url = (options?: RouteQueryOptions) => {
    return held.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\HeldSaleController::held
 * @see app/Http/Controllers/HeldSaleController.php:13
 * @route '/api/sales/held'
 */
held.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: held.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\HeldSaleController::held
 * @see app/Http/Controllers/HeldSaleController.php:13
 * @route '/api/sales/held'
 */
held.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: held.url(options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\HeldSaleController::held
 * @see app/Http/Controllers/HeldSaleController.php:13
 * @route '/api/sales/held'
 */
    const heldForm = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: held.url(options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\HeldSaleController::held
 * @see app/Http/Controllers/HeldSaleController.php:13
 * @route '/api/sales/held'
 */
        heldForm.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: held.url(options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\HeldSaleController::held
 * @see app/Http/Controllers/HeldSaleController.php:13
 * @route '/api/sales/held'
 */
        heldForm.head = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: held.url({
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'HEAD',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'get',
        })
    
    held.form = heldForm
/**
* @see \App\Http\Controllers\HeldSaleController::hold
 * @see app/Http/Controllers/HeldSaleController.php:18
 * @route '/api/sales/held'
 */
export const hold = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: hold.url(options),
    method: 'post',
})

hold.definition = {
    methods: ["post"],
    url: '/api/sales/held',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\HeldSaleController::hold
 * @see app/Http/Controllers/HeldSaleController.php:18
 * @route '/api/sales/held'
 */
hold.url = (options?: RouteQueryOptions) => {
    return hold.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\HeldSaleController::hold
 * @see app/Http/Controllers/HeldSaleController.php:18
 * @route '/api/sales/held'
 */
hold.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: hold.url(options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\HeldSaleController::hold
 * @see app/Http/Controllers/HeldSaleController.php:18
 * @route '/api/sales/held'
 */
    const holdForm = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: hold.url(options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\HeldSaleController::hold
 * @see app/Http/Controllers/HeldSaleController.php:18
 * @route '/api/sales/held'
 */
        holdForm.post = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: hold.url(options),
            method: 'post',
        })
    
    hold.form = holdForm
/**
* @see \App\Http\Controllers\SaleActionController::voidAction
 * @see app/Http/Controllers/SaleActionController.php:13
 * @route '/api/sales/{sale}/void'
 */
export const voidAction = (args: { sale: string | number | { id: string | number } } | [sale: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: voidAction.url(args, options),
    method: 'post',
})

voidAction.definition = {
    methods: ["post"],
    url: '/api/sales/{sale}/void',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\SaleActionController::voidAction
 * @see app/Http/Controllers/SaleActionController.php:13
 * @route '/api/sales/{sale}/void'
 */
voidAction.url = (args: { sale: string | number | { id: string | number } } | [sale: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { sale: args }
    }

            if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
            args = { sale: args.id }
        }
    
    if (Array.isArray(args)) {
        args = {
                    sale: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        sale: typeof args.sale === 'object'
                ? args.sale.id
                : args.sale,
                }

    return voidAction.definition.url
            .replace('{sale}', parsedArgs.sale.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\SaleActionController::voidAction
 * @see app/Http/Controllers/SaleActionController.php:13
 * @route '/api/sales/{sale}/void'
 */
voidAction.post = (args: { sale: string | number | { id: string | number } } | [sale: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: voidAction.url(args, options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\SaleActionController::voidAction
 * @see app/Http/Controllers/SaleActionController.php:13
 * @route '/api/sales/{sale}/void'
 */
    const voidActionForm = (args: { sale: string | number | { id: string | number } } | [sale: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: voidAction.url(args, options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\SaleActionController::voidAction
 * @see app/Http/Controllers/SaleActionController.php:13
 * @route '/api/sales/{sale}/void'
 */
        voidActionForm.post = (args: { sale: string | number | { id: string | number } } | [sale: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: voidAction.url(args, options),
            method: 'post',
        })
    
    voidAction.form = voidActionForm
/**
* @see \App\Http\Controllers\SaleActionController::refundAction
 * @see app/Http/Controllers/SaleActionController.php:18
 * @route '/api/sales/{sale}/refund'
 */
export const refundAction = (args: { sale: string | number | { id: string | number } } | [sale: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: refundAction.url(args, options),
    method: 'post',
})

refundAction.definition = {
    methods: ["post"],
    url: '/api/sales/{sale}/refund',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\SaleActionController::refundAction
 * @see app/Http/Controllers/SaleActionController.php:18
 * @route '/api/sales/{sale}/refund'
 */
refundAction.url = (args: { sale: string | number | { id: string | number } } | [sale: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { sale: args }
    }

            if (typeof args === 'object' && !Array.isArray(args) && 'id' in args) {
            args = { sale: args.id }
        }
    
    if (Array.isArray(args)) {
        args = {
                    sale: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        sale: typeof args.sale === 'object'
                ? args.sale.id
                : args.sale,
                }

    return refundAction.definition.url
            .replace('{sale}', parsedArgs.sale.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\SaleActionController::refundAction
 * @see app/Http/Controllers/SaleActionController.php:18
 * @route '/api/sales/{sale}/refund'
 */
refundAction.post = (args: { sale: string | number | { id: string | number } } | [sale: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: refundAction.url(args, options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\SaleActionController::refundAction
 * @see app/Http/Controllers/SaleActionController.php:18
 * @route '/api/sales/{sale}/refund'
 */
    const refundActionForm = (args: { sale: string | number | { id: string | number } } | [sale: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: refundAction.url(args, options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\SaleActionController::refundAction
 * @see app/Http/Controllers/SaleActionController.php:18
 * @route '/api/sales/{sale}/refund'
 */
        refundActionForm.post = (args: { sale: string | number | { id: string | number } } | [sale: string | number | { id: string | number } ] | string | number | { id: string | number }, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: refundAction.url(args, options),
            method: 'post',
        })
    
    refundAction.form = refundActionForm
const sales = {
    checkout: Object.assign(checkout, checkout),
held: Object.assign(held, held),
hold: Object.assign(hold, hold),
voidAction: Object.assign(voidAction, voidAction),
refundAction: Object.assign(refundAction, refundAction),
}

export default sales