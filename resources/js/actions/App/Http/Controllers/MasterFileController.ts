import { queryParams, type RouteQueryOptions, type RouteDefinition, type RouteFormDefinition, applyUrlDefaults } from './../../../../wayfinder'
/**
* @see \App\Http\Controllers\MasterFileController::index
 * @see app/Http/Controllers/MasterFileController.php:14
 * @route '/masterfile'
 */
export const index = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})

index.definition = {
    methods: ["get","head"],
    url: '/masterfile',
} satisfies RouteDefinition<["get","head"]>

/**
* @see \App\Http\Controllers\MasterFileController::index
 * @see app/Http/Controllers/MasterFileController.php:14
 * @route '/masterfile'
 */
index.url = (options?: RouteQueryOptions) => {
    return index.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\MasterFileController::index
 * @see app/Http/Controllers/MasterFileController.php:14
 * @route '/masterfile'
 */
index.get = (options?: RouteQueryOptions): RouteDefinition<'get'> => ({
    url: index.url(options),
    method: 'get',
})
/**
* @see \App\Http\Controllers\MasterFileController::index
 * @see app/Http/Controllers/MasterFileController.php:14
 * @route '/masterfile'
 */
index.head = (options?: RouteQueryOptions): RouteDefinition<'head'> => ({
    url: index.url(options),
    method: 'head',
})

    /**
* @see \App\Http\Controllers\MasterFileController::index
 * @see app/Http/Controllers/MasterFileController.php:14
 * @route '/masterfile'
 */
    const indexForm = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
        action: index.url(options),
        method: 'get',
    })

            /**
* @see \App\Http\Controllers\MasterFileController::index
 * @see app/Http/Controllers/MasterFileController.php:14
 * @route '/masterfile'
 */
        indexForm.get = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: index.url(options),
            method: 'get',
        })
            /**
* @see \App\Http\Controllers\MasterFileController::index
 * @see app/Http/Controllers/MasterFileController.php:14
 * @route '/masterfile'
 */
        indexForm.head = (options?: RouteQueryOptions): RouteFormDefinition<'get'> => ({
            action: index.url({
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'HEAD',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'get',
        })
    
    index.form = indexForm
/**
* @see \App\Http\Controllers\MasterFileController::store
 * @see app/Http/Controllers/MasterFileController.php:23
 * @route '/api/masterfile/{type}'
 */
export const store = (args: { type: string | number } | [type: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store.url(args, options),
    method: 'post',
})

store.definition = {
    methods: ["post"],
    url: '/api/masterfile/{type}',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\MasterFileController::store
 * @see app/Http/Controllers/MasterFileController.php:23
 * @route '/api/masterfile/{type}'
 */
store.url = (args: { type: string | number } | [type: string | number ] | string | number, options?: RouteQueryOptions) => {
    if (typeof args === 'string' || typeof args === 'number') {
        args = { type: args }
    }

    
    if (Array.isArray(args)) {
        args = {
                    type: args[0],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        type: args.type,
                }

    return store.definition.url
            .replace('{type}', parsedArgs.type.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\MasterFileController::store
 * @see app/Http/Controllers/MasterFileController.php:23
 * @route '/api/masterfile/{type}'
 */
store.post = (args: { type: string | number } | [type: string | number ] | string | number, options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: store.url(args, options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\MasterFileController::store
 * @see app/Http/Controllers/MasterFileController.php:23
 * @route '/api/masterfile/{type}'
 */
    const storeForm = (args: { type: string | number } | [type: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: store.url(args, options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\MasterFileController::store
 * @see app/Http/Controllers/MasterFileController.php:23
 * @route '/api/masterfile/{type}'
 */
        storeForm.post = (args: { type: string | number } | [type: string | number ] | string | number, options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: store.url(args, options),
            method: 'post',
        })
    
    store.form = storeForm
/**
* @see \App\Http\Controllers\MasterFileController::update
 * @see app/Http/Controllers/MasterFileController.php:30
 * @route '/api/masterfile/{type}/{id}'
 */
export const update = (args: { type: string | number, id: string | number } | [type: string | number, id: string | number ], options?: RouteQueryOptions): RouteDefinition<'put'> => ({
    url: update.url(args, options),
    method: 'put',
})

update.definition = {
    methods: ["put"],
    url: '/api/masterfile/{type}/{id}',
} satisfies RouteDefinition<["put"]>

/**
* @see \App\Http\Controllers\MasterFileController::update
 * @see app/Http/Controllers/MasterFileController.php:30
 * @route '/api/masterfile/{type}/{id}'
 */
update.url = (args: { type: string | number, id: string | number } | [type: string | number, id: string | number ], options?: RouteQueryOptions) => {
    if (Array.isArray(args)) {
        args = {
                    type: args[0],
                    id: args[1],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        type: args.type,
                                id: args.id,
                }

    return update.definition.url
            .replace('{type}', parsedArgs.type.toString())
            .replace('{id}', parsedArgs.id.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\MasterFileController::update
 * @see app/Http/Controllers/MasterFileController.php:30
 * @route '/api/masterfile/{type}/{id}'
 */
update.put = (args: { type: string | number, id: string | number } | [type: string | number, id: string | number ], options?: RouteQueryOptions): RouteDefinition<'put'> => ({
    url: update.url(args, options),
    method: 'put',
})

    /**
* @see \App\Http\Controllers\MasterFileController::update
 * @see app/Http/Controllers/MasterFileController.php:30
 * @route '/api/masterfile/{type}/{id}'
 */
    const updateForm = (args: { type: string | number, id: string | number } | [type: string | number, id: string | number ], options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: update.url(args, {
                    [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                        _method: 'PUT',
                        ...(options?.query ?? options?.mergeQuery ?? {}),
                    }
                }),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\MasterFileController::update
 * @see app/Http/Controllers/MasterFileController.php:30
 * @route '/api/masterfile/{type}/{id}'
 */
        updateForm.put = (args: { type: string | number, id: string | number } | [type: string | number, id: string | number ], options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: update.url(args, {
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'PUT',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'post',
        })
    
    update.form = updateForm
/**
* @see \App\Http\Controllers\MasterFileController::deactivate
 * @see app/Http/Controllers/MasterFileController.php:37
 * @route '/api/masterfile/{type}/{id}/deactivate'
 */
export const deactivate = (args: { type: string | number, id: string | number } | [type: string | number, id: string | number ], options?: RouteQueryOptions): RouteDefinition<'patch'> => ({
    url: deactivate.url(args, options),
    method: 'patch',
})

deactivate.definition = {
    methods: ["patch"],
    url: '/api/masterfile/{type}/{id}/deactivate',
} satisfies RouteDefinition<["patch"]>

/**
* @see \App\Http\Controllers\MasterFileController::deactivate
 * @see app/Http/Controllers/MasterFileController.php:37
 * @route '/api/masterfile/{type}/{id}/deactivate'
 */
deactivate.url = (args: { type: string | number, id: string | number } | [type: string | number, id: string | number ], options?: RouteQueryOptions) => {
    if (Array.isArray(args)) {
        args = {
                    type: args[0],
                    id: args[1],
                }
    }

    args = applyUrlDefaults(args)

    const parsedArgs = {
                        type: args.type,
                                id: args.id,
                }

    return deactivate.definition.url
            .replace('{type}', parsedArgs.type.toString())
            .replace('{id}', parsedArgs.id.toString())
            .replace(/\/+$/, '') + queryParams(options)
}

/**
* @see \App\Http\Controllers\MasterFileController::deactivate
 * @see app/Http/Controllers/MasterFileController.php:37
 * @route '/api/masterfile/{type}/{id}/deactivate'
 */
deactivate.patch = (args: { type: string | number, id: string | number } | [type: string | number, id: string | number ], options?: RouteQueryOptions): RouteDefinition<'patch'> => ({
    url: deactivate.url(args, options),
    method: 'patch',
})

    /**
* @see \App\Http\Controllers\MasterFileController::deactivate
 * @see app/Http/Controllers/MasterFileController.php:37
 * @route '/api/masterfile/{type}/{id}/deactivate'
 */
    const deactivateForm = (args: { type: string | number, id: string | number } | [type: string | number, id: string | number ], options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: deactivate.url(args, {
                    [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                        _method: 'PATCH',
                        ...(options?.query ?? options?.mergeQuery ?? {}),
                    }
                }),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\MasterFileController::deactivate
 * @see app/Http/Controllers/MasterFileController.php:37
 * @route '/api/masterfile/{type}/{id}/deactivate'
 */
        deactivateForm.patch = (args: { type: string | number, id: string | number } | [type: string | number, id: string | number ], options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: deactivate.url(args, {
                        [options?.mergeQuery ? 'mergeQuery' : 'query']: {
                            _method: 'PATCH',
                            ...(options?.query ?? options?.mergeQuery ?? {}),
                        }
                    }),
            method: 'post',
        })
    
    deactivate.form = deactivateForm
const MasterFileController = { index, store, update, deactivate }

export default MasterFileController