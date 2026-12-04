import { queryParams, type RouteQueryOptions, type RouteDefinition, type RouteFormDefinition } from './../../../../wayfinder'
/**
* @see \App\Http\Controllers\CheckoutController::__invoke
 * @see app/Http/Controllers/CheckoutController.php:11
 * @route '/api/sales/checkout'
 */
export const __invoke = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: __invoke.url(options),
    method: 'post',
})

__invoke.definition = {
    methods: ["post"],
    url: '/api/sales/checkout',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\CheckoutController::__invoke
 * @see app/Http/Controllers/CheckoutController.php:11
 * @route '/api/sales/checkout'
 */
__invoke.url = (options?: RouteQueryOptions) => {
    return __invoke.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\CheckoutController::__invoke
 * @see app/Http/Controllers/CheckoutController.php:11
 * @route '/api/sales/checkout'
 */
__invoke.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: __invoke.url(options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\CheckoutController::__invoke
 * @see app/Http/Controllers/CheckoutController.php:11
 * @route '/api/sales/checkout'
 */
    const __invokeForm = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: __invoke.url(options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\CheckoutController::__invoke
 * @see app/Http/Controllers/CheckoutController.php:11
 * @route '/api/sales/checkout'
 */
        __invokeForm.post = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: __invoke.url(options),
            method: 'post',
        })
    
    __invoke.form = __invokeForm
const CheckoutController = { __invoke }

export default CheckoutController