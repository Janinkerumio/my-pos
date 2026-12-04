<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;

uses(RefreshDatabase::class);

it('does not create an account when the super administrator role is missing', function () {
    $this->artisan('pos:create-admin')
        ->expectsOutputToContain('The super administrator role does not exist.')
        ->assertExitCode(1);

    $this->assertDatabaseCount('users', 0);
});

it('creates and assigns a super administrator account', function () {
    Role::create(['name' => 'super-admin', 'guard_name' => 'web']);

    $this->artisan('pos:create-admin')
        ->expectsQuestion('Name', 'System Admin')
        ->expectsQuestion('Email', 'ADMIN@example.test')
        ->expectsQuestion('Password (minimum 12 characters)', 'A-Very-Strong-123')
        ->expectsOutputToContain('Super administrator admin@example.test created.')
        ->assertExitCode(0);

    $user = User::query()->where('email', 'admin@example.test')->firstOrFail();

    expect($user->hasRole('super-admin'))->toBeTrue();
});
