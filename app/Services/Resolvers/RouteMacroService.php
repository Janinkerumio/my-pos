<?php

namespace App\Services\Resolvers;

use App\Enums\ApiControllerNames;
use App\Enums\InertiaControllerNames;
use Illuminate\Support\Facades\Route;

class RouteMacroService
{
    public static function register(): void
    {
        static::macros();
    }

    private static function macros(): void
    {
        Route::macro('invokeAction', function (string $uri, string $name, string $method = 'get') {
            return Route::match([$method], $uri, [InertiaControllerNames::tryFrom($name)->controller(), '__invoke']);
        });

        Route::macro('apiInvokeAction', function (string $uri, string $name, string $method = 'get') {
            return Route::match([$method], $uri, [ApiControllerNames::tryFrom($name)->controller(), '__invoke']);
        });

        Route::macro('mainPage', function (string $uri, string $name) {
            return Route::inertia($uri, "$name/Main");
        });

        Route::macro('inertiaAction', function (string $uri, string $name) {
            return Route::get($uri, [InertiaControllerNames::tryFrom($name)->controller(), 'index']);
        });

        Route::macro('getEditView', function (string $uri, string $name) {
            return Route::get($uri, [InertiaControllerNames::tryFrom($name)->controller(), 'edit']);
        });

        Route::macro('getShowView', function (string $uri, string $name) {
            return Route::get($uri, [InertiaControllerNames::tryFrom($name)->controller(), 'show']);
        });

        Route::macro('getRequest', function (string $uri, string $name, string $method = 'index') {
            return Route::get($uri, [ApiControllerNames::tryFrom($name)->controller(), $method]);
        });

        Route::macro('postRequest', function (string $uri, string $name, string $method = 'store') {
            return Route::post($uri, [ApiControllerNames::tryFrom($name)->controller(), $method]);
        });

        Route::macro('putRequest', function (string $uri, string $name, string $method = 'update') {
            return Route::put($uri, [ApiControllerNames::tryFrom($name)->controller(), $method]);
        });

        Route::macro('patchRequest', function (string $uri, string $name, string $method = 'update') {
            return Route::patch($uri, [ApiControllerNames::tryFrom($name)->controller(), $method]);
        });
    }
}
