<?php

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

uses(RefreshDatabase::class);

it('removes legacy special discount metadata and seeded rows from existing installs', function () {
    Schema::create('discounts', function (Blueprint $table): void {
        $table->id();
        $table->string('name', 100);
        $table->string('code', 40)->unique();
        $table->string('type', 20);
        $table->unsignedBigInteger('value');
        $table->boolean('is_special')->default(false);
        $table->boolean('requires_approval')->default(false);
        $table->boolean('is_active')->default(true);
        $table->timestamps();
    });

    foreach ([
        ['name' => 'Senior Citizen', 'code' => 'senior', 'type' => 'percent', 'value' => 2000, 'is_special' => true, 'requires_approval' => true, 'is_active' => true],
        ['name' => 'PWD', 'code' => 'pwd', 'type' => 'percent', 'value' => 2000, 'is_special' => true, 'requires_approval' => true, 'is_active' => true],
        ['name' => 'Staff Discount', 'code' => 'staff', 'type' => 'percent', 'value' => 500, 'is_special' => false, 'requires_approval' => false, 'is_active' => true],
    ] as $discount) {
        DB::table('discounts')->insert([
            ...$discount,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    $migration = require database_path('migrations/2026_11_13_000001_remove_special_discount_metadata.php');
    $migration->up();

    expect(Schema::hasColumn('discounts', 'is_special'))->toBeFalse()
        ->and(Schema::hasColumn('discounts', 'requires_approval'))->toBeFalse();

    $this->assertDatabaseMissing('discounts', ['code' => 'senior']);
    $this->assertDatabaseMissing('discounts', ['code' => 'pwd']);
    $this->assertDatabaseHas('discounts', ['code' => 'staff']);
});

it('restores legacy discount metadata and seeded rows when rolled back', function () {
    Schema::create('discounts', function (Blueprint $table): void {
        $table->id();
        $table->string('name', 100);
        $table->string('code', 40)->unique();
        $table->string('type', 20);
        $table->unsignedBigInteger('value');
        $table->boolean('is_active')->default(true);
        $table->timestamps();
    });

    $migration = require database_path('migrations/2026_11_13_000001_remove_special_discount_metadata.php');
    $migration->down();

    expect(Schema::hasColumn('discounts', 'is_special'))->toBeTrue()
        ->and(Schema::hasColumn('discounts', 'requires_approval'))->toBeTrue();

    $this->assertDatabaseHas('discounts', ['code' => 'senior', 'is_special' => true, 'requires_approval' => true]);
    $this->assertDatabaseHas('discounts', ['code' => 'pwd', 'is_special' => true, 'requires_approval' => true]);
});
