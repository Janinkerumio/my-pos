<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureModuleAccess
{
    public function handle(Request $request, Closure $next, string $module): Response
    {
        $user = $request->user();

        abort_unless($user, 401);

        if ($user->hasRole(config('pos.super_admin_role'))) {
            return $next($request);
        }

        $hasAccess = $user->getAllPermissions()->contains(
            fn ($permission): bool => str_starts_with($permission->name, $module.'.'),
        );

        abort_unless($hasAccess, 403);

        return $next($request);
    }
}
