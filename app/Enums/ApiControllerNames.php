<?php

namespace App\Enums;

enum ApiControllerNames: string
{
    case PinLoginController = 'PinLogin';
    case ClientOptionsController = 'ClientOptions';
    case ProductSearchController = 'ProductSearch';
    case InventoryController = 'Inventory';
    case ProductsController = 'Products';
    case UsersController = 'Users';
    case MasterFileController = 'MasterFile';
    case ProfileController = 'Profile';
    case StoreProfileController = 'StoreProfile';
    case SecurityController = 'Security';
    case ShiftOpenController = 'ShiftOpen';
    case ShiftCashControlController = 'ShiftCashControl';
    case CheckoutController = 'Checkout';
    case HeldSaleController = 'HeldSale';
    case SaleActionController = 'SaleAction';

    /**
     * @return class-string<\App\Http\Controllers\Controller>
     */
    public function controller(): string
    {
        return match ($this) {
            self::PinLoginController => \App\Http\Controllers\Auth\PinLoginController::class,
            self::ClientOptionsController => \App\Http\Controllers\ClientOptionsController::class,
            self::ProductSearchController => \App\Http\Controllers\ProductSearchController::class,
            self::InventoryController => \App\Http\Controllers\InventoryController::class,
            self::ProductsController => \App\Http\Controllers\ProductsController::class,
            self::UsersController => \App\Http\Controllers\UsersController::class,
            self::MasterFileController => \App\Http\Controllers\MasterFileController::class,
            self::ProfileController => \App\Http\Controllers\Settings\ProfileController::class,
            self::StoreProfileController => \App\Http\Controllers\Settings\StoreProfileController::class,
            self::SecurityController => \App\Http\Controllers\Settings\SecurityController::class,
            self::ShiftOpenController => \App\Http\Controllers\ShiftOpenController::class,
            self::ShiftCashControlController => \App\Http\Controllers\ShiftCashControlController::class,
            self::CheckoutController => \App\Http\Controllers\CheckoutController::class,
            self::HeldSaleController => \App\Http\Controllers\HeldSaleController::class,
            self::SaleActionController => \App\Http\Controllers\SaleActionController::class,
        };
    }
}
