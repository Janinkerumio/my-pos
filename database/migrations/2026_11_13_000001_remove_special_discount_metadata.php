<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('discounts')) {
            return;
        }

        if (Schema::hasColumn('discounts', 'is_special') && Schema::hasColumn('discounts', 'requires_approval')) {
            DB::table('discounts')
                ->whereIn('code', ['senior', 'pwd'])
                ->where('is_special', true)
                ->where('requires_approval', true)
                ->delete();
        }

        $columns = array_values(array_filter(
            ['is_special', 'requires_approval'],
            fn (string $column): bool => Schema::hasColumn('discounts', $column),
        ));

        if ($columns !== []) {
            Schema::table('discounts', function (Blueprint $table) use ($columns): void {
                $table->dropColumn($columns);
            });
        }
    }

    public function down(): void
    {
        if (! Schema::hasTable('discounts')) {
            return;
        }

        $hasSpecial = Schema::hasColumn('discounts', 'is_special');
        $hasApproval = Schema::hasColumn('discounts', 'requires_approval');

        if (! $hasSpecial || ! $hasApproval) {
            Schema::table('discounts', function (Blueprint $table) use ($hasSpecial, $hasApproval): void {
                if (! $hasSpecial) {
                    $table->boolean('is_special')->default(false);
                }

                if (! $hasApproval) {
                    $table->boolean('requires_approval')->default(false);
                }
            });
        }

        $now = now();
        DB::table('discounts')->insertOrIgnore([
            [
                'name' => 'Senior Citizen',
                'code' => 'senior',
                'type' => 'percent',
                'value' => 2000,
                'is_special' => true,
                'requires_approval' => true,
                'is_active' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'name' => 'PWD',
                'code' => 'pwd',
                'type' => 'percent',
                'value' => 2000,
                'is_special' => true,
                'requires_approval' => true,
                'is_active' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ]);
    }
};
