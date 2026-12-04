import { queryParams, type RouteQueryOptions, type RouteDefinition, type RouteFormDefinition } from './../../../../wayfinder'
/**
* @see \App\Http\Controllers\ShiftOpenController::__invoke
 * @see app/Http/Controllers/ShiftOpenController.php:11
 * @route '/api/shifts/open'
 */
export const __invoke = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: __invoke.url(options),
    method: 'post',
})

__invoke.definition = {
    methods: ["post"],
    url: '/api/shifts/open',
} satisfies RouteDefinition<["post"]>

/**
* @see \App\Http\Controllers\ShiftOpenController::__invoke
 * @see app/Http/Controllers/ShiftOpenController.php:11
 * @route '/api/shifts/open'
 */
__invoke.url = (options?: RouteQueryOptions) => {
    return __invoke.definition.url + queryParams(options)
}

/**
* @see \App\Http\Controllers\ShiftOpenController::__invoke
 * @see app/Http/Controllers/ShiftOpenController.php:11
 * @route '/api/shifts/open'
 */
__invoke.post = (options?: RouteQueryOptions): RouteDefinition<'post'> => ({
    url: __invoke.url(options),
    method: 'post',
})

    /**
* @see \App\Http\Controllers\ShiftOpenController::__invoke
 * @see app/Http/Controllers/ShiftOpenController.php:11
 * @route '/api/shifts/open'
 */
    const __invokeForm = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
        action: __invoke.url(options),
        method: 'post',
    })

            /**
* @see \App\Http\Controllers\ShiftOpenController::__invoke
 * @see app/Http/Controllers/ShiftOpenController.php:11
 * @route '/api/shifts/open'
 */
        __invokeForm.post = (options?: RouteQueryOptions): RouteFormDefinition<'post'> => ({
            action: __invoke.url(options),
            method: 'post',
        })
    
    __invoke.form = __invokeForm
const ShiftOpenController = { __invoke }

export default ShiftOpenController