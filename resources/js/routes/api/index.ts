import { queryParams, type RouteQueryOptions, type RouteDefinition, type RouteFormDefinition } from './../../wayfinder'
import pin from './pin'
import products from './products'
import inventory from './inventory'
import users from './users'
import masterfile from './masterfile'
import profile from './profile'
import settings from './settings'
import shifts from './shifts'
import sales from './sales'
/**
* @see \App\Http\Controllers\ClientOptionsController::options
 * @see app/Http/Controllers/ClientOptionsController.php:10
 * @route '/api/options'
 */
export const options = (routeOptions?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: options.url(routeOptions),
    method: 'get',
})

options.definition = {
    methods: ["get","head"],
    url: '/api/options',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\ClientOptionsController::options
 * @see app/Http/Controllers/ClientOptionsController.php:10
 * @route '/api/options'
 */
options.url = (routeOptions?: RouteQueryOptions) => {
    return options.definition.url
 + queryParams(routeOptions)
}

/**
* @see \App\Http\Controllers\ClientOptionsController::options
 * @see app/Http/Controllers/ClientOptionsController.php:10
 * @route '/api/options'
 */
options.get = (routeOptions?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: options.url(routeOptions),
    method: 'get',
})
/**
* @see \App\Http\Controllers\ClientOptionsController::options
 * @see app/Http/Controllers/ClientOptionsController.php:10
 * @route '/api/options'
 */
options.head = (routeOptions?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: options.url(routeOptions),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\ClientOptionsController::options
 * @see app/Http/Controllers/ClientOptionsController.php:10
 * @route '/api/options'
 */
    const optionsForm = (routeOptions?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: options.url(
            
                            routeOptions
                   ),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\ClientOptionsController::options
 * @see app/Http/Controllers/ClientOptionsController.php:10
 * @route '/api/options'
 */
        optionsForm.get = (routeOptions?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: options.url(
                
                                routeOptions
                           ),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\ClientOptionsController::options
 * @see app/Http/Controllers/ClientOptionsController.php:10
 * @route '/api/options'
 */
        optionsForm.head = (routeOptions?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: options.url({
                        [routeOptions?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'HEAD',
                            ...(routeOptions?.query ?? routeOptions?.mergeQuery ?? {}),
                        }
                    }),
            method: 'get',
        })
    
    options.form = optionsForm
const api = {
    pin: Object.assign(pin, pin),
options: Object.assign(options, options),
products: Object.assign(products, products),
inventory: Object.assign(inventory, inventory),
users: Object.assign(users, users),
masterfile: Object.assign(masterfile, masterfile),
profile: Object.assign(profile, profile),
settings: Object.assign(settings, settings),
shifts: Object.assign(shifts, shifts),
sales: Object.assign(sales, sales),
}

export default api