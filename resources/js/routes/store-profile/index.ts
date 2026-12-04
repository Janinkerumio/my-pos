import { queryParams, type RouteQueryOptions, type RouteDefinition, type RouteFormDefinition } from './../../wayfinder'
/**
* @see \App\Http\Controllers\Settings\StoreProfileController::edit
 * @see app/Http/Controllers/Settings/StoreProfileController.php:15
 * @route '/settings/store'
 */
export const edit = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: edit.url(options),
    method: 'get',
})

edit.definition = {
    methods: ["get","head"],
    url: '/settings/store',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\Settings\StoreProfileController::edit
 * @see app/Http/Controllers/Settings/StoreProfileController.php:15
 * @route '/settings/store'
 */
edit.url = (options?: RouteQueryOptions) => {
    return edit.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Settings\StoreProfileController::edit
 * @see app/Http/Controllers/Settings/StoreProfileController.php:15
 * @route '/settings/store'
 */
edit.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: edit.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\Settings\StoreProfileController::edit
 * @see app/Http/Controllers/Settings/StoreProfileController.php:15
 * @route '/settings/store'
 */
edit.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: edit.url(options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\Settings\StoreProfileController::edit
 * @see app/Http/Controllers/Settings/StoreProfileController.php:15
 * @route '/settings/store'
 */
    const editForm = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: edit.url(options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\Settings\StoreProfileController::edit
 * @see app/Http/Controllers/Settings/StoreProfileController.php:15
 * @route '/settings/store'
 */
        editForm.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: edit.url(options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\Settings\StoreProfileController::edit
 * @see app/Http/Controllers/Settings/StoreProfileController.php:15
 * @route '/settings/store'
 */
        editForm.head = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: edit.url({
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'HEAD',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'get',
        })
    
    edit.form = editForm
const storeProfile = {
    edit: Object.assign(edit, edit),
}

export default storeProfile