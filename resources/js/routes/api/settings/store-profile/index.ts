import { queryParams, type RouteQueryOptions, type RouteDefinition, type RouteFormDefinition } from './../../../../wayfinder'
/**
* @see \App\Http\Controllers\Settings\StoreProfileController::update
 * @see app/Http/Controllers/Settings/StoreProfileController.php:24
 * @route '/api/settings/store'
 */
export const update = (options?: RouteQueryOptions): RouteDefinition<'patch'> => ({
    url: update.url(options),
    method: 'patch',
})

update.definition = {
    methods: ["patch"],
    url: '/api/settings/store',
} satisfies RouteDefinition<["patch"]>

/**
* @see \App\Http\Controllers\Settings\StoreProfileController::update
 * @see app/Http/Controllers/Settings/StoreProfileController.php:24
 * @route '/api/settings/store'
 */
update.url = (options?: RouteQueryOptions) => {
    return update.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\Settings\StoreProfileController::update
 * @see app/Http/Controllers/Settings/StoreProfileController.php:24
 * @route '/api/settings/store'
 */
update.patch = (options?: RouteQueryOptions): RouteDefinition<'patch'> => ({
    url: update.url(options),
    method: 'patch',
})

    /**
* @see \App\Http\Controllers\Settings\StoreProfileController::update
 * @see app/Http/Controllers/Settings/StoreProfileController.php:24
 * @route '/api/settings/store'
 */
    const updateForm = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: update.url({
                    [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                        _method: 'PATCH',
                        ...(options?.query ?? options?.mergeQuery ?? {}),
                    }
                }),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\Settings\StoreProfileController::update
 * @see app/Http/Controllers/Settings/StoreProfileController.php:24
 * @route '/api/settings/store'
 */
        updateForm.patch = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: update.url({
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'PATCH',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'post',
        })
    
    update.form = updateForm
const storeProfile = {
    update: Object.assign(update, update),
}

export default storeProfile