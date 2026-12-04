<?php

use App\Models\User;
use Database\Seeders\PermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Route;

uses(RefreshDatabase::class);

beforeEach(function (): void {
    $this->seed(PermissionSeeder::class);
});
it('boots the MVC application and exposes the expected route graph', function (): void {
    expect(Route::has('login'))
        ->toBeTrue()
        ->and(Route::has('app.dashboard'))->toBeTrue()
        ->and(Route::has('app.pos'))->toBeTrue()
        ->and(Route::has('app.products'))->toBeTrue()
        ->and(Route::has('app.inventory'))->toBeTrue()
        ->and(Route::has('api.options'))->toBeTrue()
        ->and(Route::has('api.products.search'))->toBeTrue()
        ->and(Route::has('settings.index'))->toBeTrue();
});

it('allows authorized users to traverse expected module routes', function (): void {
    $user = User::factory()->create(['is_active' => true]);
    $user->givePermissionTo([
        'pos.access',
        'products.manage',
        'inventory.adjust',
        'settings.store-profile',
    ]);

    $this->actingAs($user)->get('/dashboard')->assertOk();
    $this->actingAs($user)->get('/pos')->assertOk();
    $this->actingAs($user)->get('/products')->assertOk();
    $this->actingAs($user)->get('/inventory')->assertOk();
    $this->actingAs($user)->get('/settings/store')->assertOk();
    $this->actingAs($user)->get('/api/options')->assertOk();
});

it('blocks unexpected module access and inactive users with the expected security responses', function (): void {
    $user = User::factory()->create(['is_active' => true]);

    $this->actingAs($user)->get('/pos')->assertForbidden();
    $this->actingAs($user)->get('/products')->assertForbidden();

    $user->update(['is_active' => false]);

    $response = $this->actingAs($user)->get('/dashboard');
    expect($response->getStatusCode())->toBeIn([302, 401]);

    $guardedOptions = $this->get('/api/options');
    expect($guardedOptions->getStatusCode())->toBeIn([302, 401]);
});

it('converts invalid module payloads into form request validation errors', function (): void {
    $user = User::factory()->create(['is_active' => true]);
    $user->givePermissionTo(['products.manage', 'inventory.adjust', 'settings.store-profile']);

    $this->actingAs($user)->post('/api/products', [
        'category_id' => 'x',
        'name' => '',
        'barcode' => 'duplicate-barcode',
        'price_cents' => -1,
        'track_stock' => 'not-a-boolean',
        'stock' => -3,
    ])->assertUnprocessable()
        ->assertJsonValidationErrors(['category_id', 'name', 'price_cents', 'track_stock', 'stock']);

    $this->actingAs($user)->post('/api/inventory/adjustments', [
        'product_id' => 999,
        'direction' => 'sideways',
        'quantity' => 0,
        'reason' => '',
    ])->assertUnprocessable()
        ->assertJsonValidationErrors(['product_id', 'direction', 'quantity', 'reason']);

    $this->actingAs($user)->patch('/api/settings/store', [
        'name' => '',
        'address' => '',
        'operation_started_at' => 'not-a-date',
        'owner_name' => '',
    ])->assertUnprocessable()
        ->assertJsonValidationErrors(['name', 'address', 'operation_started_at', 'owner_name']);
});

it('retains the expected deployment smoke check for the generic system boot path', function (): void {
    $user = User::factory()->create(['is_active' => true]);
    $user->givePermissionTo(['pos.access']);

    $this->actingAs($user)->get('/')->assertOk();
    $this->actingAs($user)->get('/api/products/search')->assertOk();
});
