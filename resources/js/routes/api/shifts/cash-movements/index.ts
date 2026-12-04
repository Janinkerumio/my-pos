import { queryParams, type RouteQueryOptions, type RouteDefinition, type RouteFormDefinition } from './../../../../wayfinder'
/**
* @see \App\Http\Controllers\ShiftCashControlController::store
 * @see app/Http/Controllers/ShiftCashControlController.php:18
 * @route '/api/shifts/cash-movements'
 */
export const store = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store.url(options),
    method: 'post',
})

store.definition = {
    methods: ["post"],
    url: '/api/shifts/cash-movements',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\ShiftCashControlController::store
 * @see app/Http/Controllers/ShiftCashControlController.php:18
 * @route '/api/shifts/cash-movements'
 */
store.url = (options?: RouteQueryOptions) => {
    return store.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\ShiftCashControlController::store
 * @see app/Http/Controllers/ShiftCashControlController.php:18
 * @route '/api/shifts/cash-movements'
 */
store.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store.url(options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\ShiftCashControlController::store
 * @see app/Http/Controllers/ShiftCashControlController.php:18
 * @route '/api/shifts/cash-movements'
 */
    const storeForm = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: store.url(options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\ShiftCashControlController::store
 * @see app/Http/Controllers/ShiftCashControlController.php:18
 * @route '/api/shifts/cash-movements'
 */
        storeForm.post = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: store.url(options),
            method: 'post',
        })
    
    store.form = storeForm
const cashMovements = {
    store: Object.assign(store, store),
}

export default cashMovements