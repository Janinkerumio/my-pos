import { queryParams, type RouteQueryOptions, type RouteDefinition, type RouteFormDefinition } from './../../../wayfinder'
import cashMovements from './cash-movements'
/**
* @see \App\Http\Controllers\ShiftOpenController::open
 * @see app/Http/Controllers/ShiftOpenController.php:11
 * @route '/api/shifts/open'
 */
export const open = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: open.url(options),
    method: 'post',
})

open.definition = {
    methods: ["post"],
    url: '/api/shifts/open',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\ShiftOpenController::open
 * @see app/Http/Controllers/ShiftOpenController.php:11
 * @route '/api/shifts/open'
 */
open.url = (options?: RouteQueryOptions) => {
    return open.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\ShiftOpenController::open
 * @see app/Http/Controllers/ShiftOpenController.php:11
 * @route '/api/shifts/open'
 */
open.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: open.url(options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\ShiftOpenController::open
 * @see app/Http/Controllers/ShiftOpenController.php:11
 * @route '/api/shifts/open'
 */
    const openForm = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: open.url(options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\ShiftOpenController::open
 * @see app/Http/Controllers/ShiftOpenController.php:11
 * @route '/api/shifts/open'
 */
        openForm.post = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: open.url(options),
            method: 'post',
        })
    
    open.form = openForm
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
const shifts = {
    open: Object.assign(open, open),
current: Object.assign(current, current),
cashMovements: Object.assign(cashMovements, cashMovements),
close: Object.assign(close, close),
}

export default shifts