<?php

use App\Enums\InertiaControllerNames as Controller;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'active'])->name('app.')->group(function (): void {
    Route::inertiaAction('/dashboard', 'Dashboard')->name('dashboard');
    Route::invokeAction('/pos', 'Pos')->middleware('module:pos')->name('pos');
    Route::inertiaAction('/sales', 'Sales')->middleware('module:sales')->name('sales');
    Route::getShowView('/sales/details/{sale}', 'Sales')->middleware('module:sales')->name('sales.details');
    Route::getShowView('/sales/{sale}/receipt/print', 'ReceiptPrint')->middleware('can:sales.reprint')->name('sales.receipt.print');
    Route::inertiaAction('/products', 'Products')->middleware('module:products')->name('products');
    Route::inertiaAction('/inventory', 'Inventory')->middleware('module:inventory')->name('inventory');
    Route::inertiaAction('/shifts', 'Shifts')->middleware('module:shifts')->name('shifts');
    Route::inertiaAction('/reports', 'Reports')->middleware('module:reports')->name('reports');
    Route::get('/reports/print', [Controller::tryFrom('Reports')->controller(), 'print'])->middleware('module:reports')->name('reports.print');
    Route::inertiaAction('/users', 'Users')->middleware('module:users')->name('users');
    Route::inertiaAction('/masterfile', 'MasterFile')->middleware('module:masterfile')->name('masterfile');
    Route::inertia('/no-access', 'errors/NoAccess')->name('no-access');
});
