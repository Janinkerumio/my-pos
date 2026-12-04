import { queryParams, type RouteQueryOptions, type RouteDefinition, type RouteFormDefinition } from './../../../../wayfinder'
/**
* @see \App\Http\Controllers\ProductSearchController::__invoke
 * @see app/Http/Controllers/ProductSearchController.php:11
 * @route '/api/products/search'
 */
export const __invoke = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: __invoke.url(options),
    method: 'get',
})

__invoke.definition = {
    methods: ["get","head"],
    url: '/api/products/search',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\ProductSearchController::__invoke
 * @see app/Http/Controllers/ProductSearchController.php:11
 * @route '/api/products/search'
 */
__invoke.url = (options?: RouteQueryOptions) => {
    return __invoke.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\ProductSearchController::__invoke
 * @see app/Http/Controllers/ProductSearchController.php:11
 * @route '/api/products/search'
 */
__invoke.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: __invoke.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\ProductSearchController::__invoke
 * @see app/Http/Controllers/ProductSearchController.php:11
 * @route '/api/products/search'
 */
__invoke.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: __invoke.url(options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\ProductSearchController::__invoke
 * @see app/Http/Controllers/ProductSearchController.php:11
 * @route '/api/products/search'
 */
    const __invokeForm = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: __invoke.url(options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\ProductSearchController::__invoke
 * @see app/Http/Controllers/ProductSearchController.php:11
 * @route '/api/products/search'
 */
        __invokeForm.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: __invoke.url(options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\ProductSearchController::__invoke
 * @see app/Http/Controllers/ProductSearchController.php:11
 * @route '/api/products/search'
 */
        __invokeForm.head = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: __invoke.url({
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'HEAD',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'get',
        })
    
    __invoke.form = __invokeForm
const ProductSearchController = { __invoke }

export default ProductSearchController