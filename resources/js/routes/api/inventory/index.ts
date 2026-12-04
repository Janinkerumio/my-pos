import { queryParams, type RouteQueryOptions, type RouteDefinition, type RouteFormDefinition } from './../../../wayfinder'
import adjustments from './adjustments'
/**
* @see \App\Http\Controllers\InventoryController::products
 * @see app/Http/Controllers/InventoryController.php:15
 * @route '/api/inventory/products'
 */
export const products = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: products.url(options),
    method: 'get',
})

products.definition = {
    methods: ["get","head"],
    url: '/api/inventory/products',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\InventoryController::products
 * @see app/Http/Controllers/InventoryController.php:15
 * @route '/api/inventory/products'
 */
products.url = (options?: RouteQueryOptions) => {
    return products.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\InventoryController::products
 * @see app/Http/Controllers/InventoryController.php:15
 * @route '/api/inventory/products'
 */
products.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: products.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\InventoryController::products
 * @see app/Http/Controllers/InventoryController.php:15
 * @route '/api/inventory/products'
 */
products.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: products.url(options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\InventoryController::products
 * @see app/Http/Controllers/InventoryController.php:15
 * @route '/api/inventory/products'
 */
    const productsForm = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: products.url(options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\InventoryController::products
 * @see app/Http/Controllers/InventoryController.php:15
 * @route '/api/inventory/products'
 */
        productsForm.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: products.url(options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\InventoryController::products
 * @see app/Http/Controllers/InventoryController.php:15
 * @route '/api/inventory/products'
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
const inventory = {
    adjustments: Object.assign(adjustments, adjustments),
products: Object.assign(products, products),
}

export default inventory