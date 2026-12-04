<?php

use Illuminate\Auth\Middleware\RequirePassword;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'active'])->group(function (): void {
    Route::mainPage('/settings', 'settings')->name('settings.index');

    Route::getEditView('/settings/profile', 'Profile')->name('profile.edit');
    Route::getEditView('/settings/store', 'StoreProfile')->name('store-profile.edit');

    Route::getEditView('/settings/security', 'Security')
        ->middleware(RequirePassword::class)
        ->name('security.edit');

    Route::inertia('/settings/appearance', 'settings/Appearance')->name('appearance.edit');
});
