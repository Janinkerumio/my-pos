<?php

namespace App\Enums;

enum InertiaControllerNames: string
{
    case PosController = 'Pos';
    case DashboardController = 'Dashboard';
    case SalesController = 'Sales';
    case ProductsController = 'Products';
    case ShiftsController = 'Shifts';
    case InventoryController = 'Inventory';
    case ReportsController = 'Reports';
    case UsersController = 'Users';
    case MasterFileController = 'MasterFile';
    case ProfileController = 'Profile';
    case SecurityController = 'Security';
    case StoreProfileController = 'StoreProfile';
    case ReceiptPrintController = 'ReceiptPrint';

    /**
     * @return class-string<\App\Http\Controllers\Controller>
     */
    public function controller(): string
    {
        return match ($this) {
            self::PosController => \App\Http\Controllers\PosController::class,
            self::DashboardController => \App\Http\Controllers\DashboardController::class,
            self::SalesController => \App\Http\Controllers\SalesController::class,
            self::ProductsController => \App\Http\Controllers\ProductsController::class,
            self::ShiftsController => \App\Http\Controllers\ShiftsController::class,
            self::InventoryController => \App\Http\Controllers\InventoryController::class,
            self::ReportsController => \App\Http\Controllers\ReportsController::class,
            self::UsersController => \App\Http\Controllers\UsersController::class,
            self::MasterFileController => \App\Http\Controllers\MasterFileController::class,
            self::ProfileController => \App\Http\Controllers\Settings\ProfileController::class,
            self::SecurityController => \App\Http\Controllers\Settings\SecurityController::class,
            self::StoreProfileController => \App\Http\Controllers\Settings\StoreProfileController::class,
            self::ReceiptPrintController => \App\Http\Controllers\ReceiptPrintController::class,
        };
    }
}
