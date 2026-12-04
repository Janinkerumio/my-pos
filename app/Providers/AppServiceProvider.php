<?php

namespace App\Providers;

use App\Models\User;
use App\Services\Report\ReportService;
use App\Services\Report\ReportServiceContract;
use App\Services\Resolvers\RouteMacroService;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(ReportServiceContract::class, ReportService::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        RouteMacroService::register();

        Gate::before(fn (User $user): ?bool => $user->hasRole(config('pos.super_admin_role')) ? true : null);
    }
}
