<?php

use Illuminate\Auth\Middleware\RequirePassword;
use Illuminate\Support\Facades\Route;

Route::prefix('api')->name('api.')->group(function (): void {
    Route::postRequest('/pin-login', 'PinLogin')->middleware(['guest', 'throttle:pin-login'])->name('pin.login.store');

    Route::middleware(['auth', 'active'])->group(function (): void {
        Route::apiInvokeAction('/options', 'ClientOptions')->name('options');
        Route::apiInvokeAction('/products/search', 'ProductSearch')->middleware('module:pos')->name('products.search');
        Route::postRequest('/inventory/adjustments', 'Inventory', 'adjust')->middleware('can:inventory.adjust')->name('inventory.adjustments.store');
        Route::getRequest('/inventory/products', 'Inventory', 'products')->middleware('can:inventory.adjust')->name('inventory.products');

        Route::postRequest('/products', 'Products')->middleware('can:products.manage')->name('products.store');
        Route::putRequest('/products/{product}', 'Products')->middleware('can:products.manage')->name('products.update');
        Route::patchRequest('/products/{product}/deactivate', 'Products', 'deactivate')->middleware('can:products.manage')->name('products.deactivate');

        Route::postRequest('/users', 'Users')->middleware('can:users.manage')->name('users.store');
        Route::putRequest('/users/{user}', 'Users')->middleware('can:users.manage')->name('users.update');
        Route::patchRequest('/users/{user}/deactivate', 'Users', 'deactivate')->middleware('can:users.manage')->name('users.deactivate');

        Route::postRequest('/masterfile/{type}', 'MasterFile', 'store')->name('masterfile.store');
        Route::putRequest('/masterfile/{type}/{id}', 'MasterFile', 'update')->name('masterfile.update');
        Route::patchRequest('/masterfile/{type}/{id}/deactivate', 'MasterFile', 'deactivate')->name('masterfile.deactivate');

        Route::patchRequest('/settings/profile', 'Profile', 'update')->name('profile.update');
        Route::patchRequest('/settings/store', 'StoreProfile', 'update')->middleware('can:settings.store-profile')->name('settings.store-profile.update');
        Route::putRequest('/settings/password', 'Security', 'update')->middleware([RequirePassword::class, 'throttle:6,1'])->name('settings.password.update');

        Route::apiInvokeAction('/shifts/open', 'ShiftOpen', 'post')->middleware('can:shifts.manage')->name('shifts.open');
        Route::getRequest('/shifts/current', 'ShiftCashControl', 'current')->middleware('can:shifts.manage')->name('shifts.current');
        Route::postRequest('/shifts/cash-movements', 'ShiftCashControl', 'movement')->middleware('can:shifts.cash-movement')->name('shifts.cash-movements.store');
        Route::postRequest('/shifts/close', 'ShiftCashControl', 'close')->middleware(['can:shifts.manage', 'throttle:10,1'])->name('shifts.close');

        Route::apiInvokeAction('/sales/checkout', 'Checkout', 'post')->middleware('module:pos')->name('sales.checkout');
        Route::getRequest('/sales/held', 'HeldSale')->middleware('can:pos.hold')->name('sales.held');
        Route::postRequest('/sales/held', 'HeldSale')->middleware('can:pos.hold')->name('sales.hold');
        Route::postRequest('/sales/{sale}/void', 'SaleAction', 'void')->middleware(['can:sales.void', 'throttle:10,1'])->name('sales.void-action');
        Route::postRequest('/sales/{sale}/refund', 'SaleAction', 'refund')->middleware(['can:sales.refund', 'throttle:10,1'])->name('sales.refund-action');
    });
});
