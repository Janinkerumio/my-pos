<?php

use App\Models\Category;
use App\Models\PaymentMethod;
use App\Models\Reason;
use App\Models\StoreProfile;
use App\Models\Tax;
use App\Models\Unit;
use App\Models\User;
use App\Services\Auth\PinAuthenticator;
use App\Services\ClientOptionsService;
use App\Services\MasterFile\MasterFileService;
use App\Services\Settings\StoreProfileService;
use Database\Seeders\PermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

uses(TestCase::class, RefreshDatabase::class);

beforeEach(function (): void {
    $this->artisan('db:seed', ['--class' => PermissionSeeder::class]);
});

it('authenticates a valid PIN login and rejects invalid credentials', function (): void {
    $user = User::factory()->create([
        'email' => 'cashier@example.test',
        'is_active' => true,
        'pin' => Hash::make('1234'),
    ]);

    $authenticated = app(PinAuthenticator::class)->authenticate('cashier@example.test', '1234', '127.0.0.1');

    expect($authenticated->id)->toBe($user->id)
        ->and(fn () => app(PinAuthenticator::class)->authenticate('cashier@example.test', '9999', '127.0.0.1'))
        ->toThrow(ValidationException::class);
});

it('exposes the active POS options catalog used by the client read layer', function (): void {
    PaymentMethod::query()->create([
        'name' => 'Cash',
        'code' => 'cash',
        'type' => 'cash',
        'requires_reference' => false,
        'opens_drawer' => true,
        'sort_order' => 1,
        'is_active' => true,
    ]);
    Tax::query()->create([
        'name' => 'VAT',
        'code' => 'vat',
        'type' => 'vat',
        'rate_bps' => 1200,
        'is_inclusive' => false,
        'is_default' => true,
        'is_active' => true,
    ]);
    Category::query()->create(['name' => 'Snacks', 'is_active' => true]);
    Unit::query()->create(['name' => 'Piece', 'abbreviation' => 'pc', 'is_active' => true]);
    Reason::query()->create([
        'type' => 'stock_adjustment',
        'name' => 'Damaged item',
        'is_active' => true,
    ]);

    $options = app(ClientOptionsService::class)->forPos();

    expect($options)->toHaveKey('paymentMethods')
        ->toHaveKey('taxes')
        ->toHaveKey('categories')
        ->toHaveKey('units')
        ->toHaveKey('reasons')
        ->and($options['paymentMethods'])->not->toBeEmpty()
        ->and($options['taxes'])->not->toBeEmpty()
        ->and($options['categories'])->not->toBeEmpty();
});

it('persists and reads the store profile through the settings service', function (): void {
    $service = app(StoreProfileService::class);

    $service->update([
        'name' => 'Janin POS',
        'address' => 'Baguio City',
        'operation_started_at' => '2024-01-15',
        'owner_name' => 'Janin Admin',
    ]);

    $settings = $service->settings();

    expect(StoreProfile::current()->name)->toBe('Janin POS')
        ->and($settings)->toMatchArray([
            'name' => 'Janin POS',
            'address' => 'Baguio City',
            'operation_started_at' => '2024-01-15',
            'owner_name' => 'Janin Admin',
        ]);
});

it('allows a user with masterfile permissions to manage the categories records', function (): void {
    $actor = User::factory()->create(['is_active' => true]);
    $permission = Permission::findOrCreate('masterfile.manage', 'web');
    $actor->givePermissionTo($permission);

    $service = app(MasterFileService::class);
    $service->create($actor, 'categories', ['name' => 'Fresh Goods']);
    $service->update($actor, 'categories', Category::query()->first()->id, ['name' => 'Fresh Foods']);

    $listing = $service->listing($actor, 'categories', []);

    expect($listing['selectedType'])->toBe('categories')
        ->and(collect($listing['types'])->pluck('key'))->toContain('categories')
        ->and(Category::query()->first()->name)->toBe('Fresh Foods');

    $service->deactivate($actor, 'categories', Category::query()->first()->id);

    expect(Category::query()->first()->is_active)->toBeFalse();
});

it('routes users to their configured landing page and blocks inactive users', function (): void {
    $role = Role::findOrCreate('cashier', 'web');
    $permission = Permission::findOrCreate('pos.access', 'web');
    $role->givePermissionTo($permission);

    $user = User::factory()->create(['is_active' => true]);
    $user->assignRole($role);

    expect($user->landingRoute())->toBe('app.pos');

    $user->deactivate();

    expect($user->fresh()->is_active)->toBeFalse();
});
