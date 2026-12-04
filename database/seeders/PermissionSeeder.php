<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class PermissionSeeder extends Seeder
{
    public function run(): void
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        Permission::query()->where(function ($query): void {
            $query->where('name', 'like', 'compliance.%')
                ->orWhere('name', 'pos.discount');
        })->delete();

        $names = collect(config('permissions.modules'))
            ->flatMap(fn (array $actions, string $module): array => array_map(fn (string $action): string => "{$module}.{$action}", $actions))
            ->values();

        foreach ($names as $name) {
            Permission::findOrCreate($name, 'web');
        }

        foreach (config('permissions.roles') as $name => $permissions) {
            $role = Role::findOrCreate($name, 'web');
            $assignedNames = $permissions === '*' ? $names : collect($permissions);
            $role->syncPermissions(Permission::query()->where('guard_name', 'web')->whereIn('name', $assignedNames)->get());
        }

        app(PermissionRegistrar::class)->forgetCachedPermissions();
    }
}
