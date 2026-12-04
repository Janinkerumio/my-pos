<?php

use App\Models\User;
use App\Services\User\UserManagementService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

uses(RefreshDatabase::class);

test('legacy compliance and retired discount permissions are excluded from user access controls', function () {
    $salePermission = Permission::create(['name' => 'sales.view', 'guard_name' => 'web']);
    $legacyPermission = Permission::create(['name' => 'compliance.readings', 'guard_name' => 'web']);
    $retiredDiscountPermission = Permission::create(['name' => 'pos.discount', 'guard_name' => 'web']);
    $superAdminRole = Role::create(['name' => 'super-admin', 'guard_name' => 'web']);
    $superAdminRole->syncPermissions([$salePermission, $legacyPermission, $retiredDiscountPermission]);

    $actor = User::factory()->create(['is_active' => true]);
    $actor->assignRole($superAdminRole);

    $target = User::factory()->create(['is_active' => true]);
    $target->givePermissionTo([$salePermission, $legacyPermission, $retiredDiscountPermission]);

    $listing = app(UserManagementService::class)->listing($actor, '');
    $listedSuperAdminRole = collect($listing['roles'])->firstWhere('name', 'super-admin');
    $listedTarget = collect($listing['users']->items())->firstWhere('id', $target->id);

    expect($listing['availablePermissions'])->toContain('sales.view')
        ->not->toContain('compliance.readings')
        ->not->toContain('pos.discount')
        ->and($listedSuperAdminRole['permissions'])->toContain('sales.view')
        ->not->toContain('compliance.readings')
        ->not->toContain('pos.discount')
        ->and($listedTarget['permissions'])->toContain('sales.view')
        ->not->toContain('compliance.readings')
        ->not->toContain('pos.discount');
});

test('legacy compliance and retired discount permissions cannot be granted through the user endpoint', function () {
    $manageUsers = Permission::create(['name' => 'users.manage', 'guard_name' => 'web']);
    Permission::create(['name' => 'compliance.readings', 'guard_name' => 'web']);
    $actor = User::factory()->create(['is_active' => true]);
    $actor->givePermissionTo($manageUsers);

    $this->actingAs($actor)->post('/api/users', [
        'name' => 'New cashier',
        'email' => 'cashier@example.test',
        'password' => 'a-strong-password',
        'roles' => ['cashier'],
        'permissions' => ['compliance.readings', 'pos.discount'],
    ])->assertUnprocessable()
        ->assertJsonValidationErrors(['permissions.0', 'permissions.1']);
});
