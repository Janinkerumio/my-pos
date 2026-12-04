import { queryParams, type RouteQueryOptions, type RouteDefinition, type RouteFormDefinition } from './../../../../wayfinder'
/**
* @see \App\Http\Controllers\ShiftCashControlController::current
 * @see app/Http/Controllers/ShiftCashControlController.php:13
 * @route '/api/shifts/current'
 */
export const current = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: current.url(options),
    method: 'get',
})

current.definition = {
    methods: ["get","head"],
    url: '/api/shifts/current',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\ShiftCashControlController::current
 * @see app/Http/Controllers/ShiftCashControlController.php:13
 * @route '/api/shifts/current'
 */
current.url = (options?: RouteQueryOptions) => {
    return current.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\ShiftCashControlController::current
 * @see app/Http/Controllers/ShiftCashControlController.php:13
 * @route '/api/shifts/current'
 */
current.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: current.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\ShiftCashControlController::current
 * @see app/Http/Controllers/ShiftCashControlController.php:13
 * @route '/api/shifts/current'
 */
current.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: current.url(options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\ShiftCashControlController::current
 * @see app/Http/Controllers/ShiftCashControlController.php:13
 * @route '/api/shifts/current'
 */
    const currentForm = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: current.url(options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\ShiftCashControlController::current
 * @see app/Http/Controllers/ShiftCashControlController.php:13
 * @route '/api/shifts/current'
 */
        currentForm.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: current.url(options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\ShiftCashControlController::current
 * @see app/Http/Controllers/ShiftCashControlController.php:13
 * @route '/api/shifts/current'
 */
        currentForm.head = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: current.url({
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'HEAD',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'get',
        })
    
    current.form = currentForm
/**
* @see \App\Http\Controllers\ShiftCashControlController::movement
 * @see app/Http/Controllers/ShiftCashControlController.php:18
 * @route '/api/shifts/cash-movements'
 */
export const movement = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: movement.url(options),
    method: 'post',
})

movement.definition = {
    methods: ["post"],
    url: '/api/shifts/cash-movements',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\ShiftCashControlController::movement
 * @see app/Http/Controllers/ShiftCashControlController.php:18
 * @route '/api/shifts/cash-movements'
 */
movement.url = (options?: RouteQueryOptions) => {
    return movement.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\ShiftCashControlController::movement
 * @see app/Http/Controllers/ShiftCashControlController.php:18
 * @route '/api/shifts/cash-movements'
 */
movement.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: movement.url(options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\ShiftCashControlController::movement
 * @see app/Http/Controllers/ShiftCashControlController.php:18
 * @route '/api/shifts/cash-movements'
 */
    const movementForm = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: movement.url(options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\ShiftCashControlController::movement
 * @see app/Http/Controllers/ShiftCashControlController.php:18
 * @route '/api/shifts/cash-movements'
 */
        movementForm.post = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: movement.url(options),
            method: 'post',
        })
    
    movement.form = movementForm
/**
* @see \App\Http\Controllers\ShiftCashControlController::close
 * @see app/Http/Controllers/ShiftCashControlController.php:23
 * @route '/api/shifts/close'
 */
export const close = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: close.url(options),
    method: 'post',
})

close.definition = {
    methods: ["post"],
    url: '/api/shifts/close',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\ShiftCashControlController::close
 * @see app/Http/Controllers/ShiftCashControlController.php:23
 * @route '/api/shifts/close'
 */
close.url = (options?: RouteQueryOptions) => {
    return close.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\ShiftCashControlController::close
 * @see app/Http/Controllers/ShiftCashControlController.php:23
 * @route '/api/shifts/close'
 */
close.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: close.url(options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\ShiftCashControlController::close
 * @see app/Http/Controllers/ShiftCashControlController.php:23
 * @route '/api/shifts/close'
 */
    const closeForm = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: close.url(options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\ShiftCashControlController::close
 * @see app/Http/Controllers/ShiftCashControlController.php:23
 * @route '/api/shifts/close'
 */
        closeForm.post = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: close.url(options),
            method: 'post',
        })
    
    close.form = closeForm
const ShiftCashControlController = { current, movement, close }

export default ShiftCashControlController