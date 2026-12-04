<?php

use App\Models\User;
use App\Services\ClientOptionsService;
use App\Services\MasterFile\MasterFileService;
use Database\Seeders\PermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Schema;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

uses(RefreshDatabase::class);

it('does not create a discount catalog table', function () {
    expect(Schema::hasTable('discounts'))->toBeFalse();
});

it('does not expose discounts as a Master File category', function () {
    $permission = Permission::create(['name' => 'masterfile.view', 'guard_name' => 'web']);
    $user = User::factory()->create(['is_active' => true]);
    $user->givePermissionTo($permission);

    $listing = app(MasterFileService::class)->listing($user, null, []);

    expect(collect($listing['types'])->pluck('key'))->not->toContain('discounts');
});

it('does not return discount options for the POS', function () {
    $options = app(ClientOptionsService::class)->forPos();

    expect($options)->not->toHaveKey('discounts');
});

it('removes the retired POS discount permission when permissions are seeded', function () {
    $permission = Permission::create(['name' => 'pos.discount', 'guard_name' => 'web']);
    $cashier = Role::create(['name' => 'cashier', 'guard_name' => 'web']);
    $cashier->givePermissionTo($permission);

    $this->seed(PermissionSeeder::class);

    $this->assertDatabaseMissing('permissions', ['name' => 'pos.discount']);
    expect($cashier->fresh()->permissions->pluck('name'))->not->toContain('pos.discount');
});
