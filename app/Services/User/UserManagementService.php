<?php

namespace App\Services\User;

use App\Models\User;
use App\Models\UserAccessAudit;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class UserManagementService
{
    public function listing(User $actor, string $search): array
    {
        $actorPermissions = $actor->getAllPermissions()->pluck('name')
            ->reject(fn (string $name): bool => str_starts_with($name, 'compliance.') || $name === 'pos.discount')
            ->values()
            ->all();
        $isSuperAdmin = $actor->hasRole(config('pos.super_admin_role'));
        $allPermissions = Permission::query()->where('guard_name', 'web')
            ->where('name', 'not like', 'compliance.%')
            ->where('name', '!=', 'pos.discount')
            ->pluck('name')
            ->all();

        return [
            'users' => User::query()->managementListing($search)
                ->paginate(20)->withQueryString()->through(fn (User $user): array => [
                    'id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->email,
                    'is_active' => $user->is_active,
                    'roles' => $user->getRoleNames(),
                    'permissions' => $user->getDirectPermissions()->pluck('name')
                        ->reject(fn (string $name): bool => str_starts_with($name, 'compliance.') || $name === 'pos.discount')
                        ->values(),
                ]),
            'filters' => ['search' => $search],
            'roles' => collect(config('permissions.roles'))->map(function (array|string $permissions, string $name) use ($actorPermissions, $isSuperAdmin, $allPermissions): ?array {
                $rolePermissions = $permissions === '*' ? $allPermissions : $permissions;

                return ! $isSuperAdmin && array_diff($rolePermissions, $actorPermissions)
                    ? null
                    : ['name' => $name, 'permissions' => $rolePermissions];
            })->filter()->values(),
            'availablePermissions' => $actorPermissions,
            'canManage' => $actor->can('users.manage'),
            'isSuperAdmin' => $isSuperAdmin,
        ];
    }

    public function create(User $actor, array $data): User
    {
        $this->ensureGrantable($actor, $data);

        return DB::transaction(function () use ($actor, $data): User {
            $user = User::create([
                'name' => $data['name'],
                'email' => mb_strtolower($data['email']),
                'password' => Hash::make($data['password']),
                'pin' => $data['pin'] ?? null,
                'is_active' => true,
            ]);

            $user->syncRoles($data['roles']);
            $user->syncPermissions($data['permissions'] ?? []);
            $this->audit($actor, $user, 'created', null);

            return $user;
        });
    }

    public function update(User $actor, User $user, array $data): void
    {
        $this->ensureGrantable($actor, $data);

        DB::transaction(function () use ($actor, $user, $data): void {
            $before = $this->accessSnapshot($user);
            $removesSuperAdmin = $user->hasRole(config('pos.super_admin_role'))
                && (! in_array(config('pos.super_admin_role'), $data['roles'], true) || ! $data['is_active']);

            if ($removesSuperAdmin) {
                $this->ensureAnotherSuperAdminExists($user);
            }

            $attributes = [
                'name' => $data['name'],
                'email' => mb_strtolower($data['email']),
                'is_active' => $data['is_active'],
            ];

            if (! empty($data['pin'])) {
                $attributes['pin'] = $data['pin'];
            }

            $user->fill($attributes);

            if (! empty($data['password'])) {
                $user->password = Hash::make($data['password']);
            }

            $user->save();
            $user->syncRoles($data['roles']);
            $user->syncPermissions($data['permissions'] ?? []);
            $this->audit($actor, $user, 'updated', $before);
        });
    }

    public function deactivate(User $actor, User $user): void
    {
        DB::transaction(function () use ($actor, $user): void {
            $before = $this->accessSnapshot($user);

            if ($user->hasRole(config('pos.super_admin_role'))) {
                $this->ensureAnotherSuperAdminExists($user);
            }

            $user->deactivate();
            $this->audit($actor, $user, 'deactivated', $before);
        });
    }

    private function ensureGrantable(User $actor, array $data): void
    {
        if ($actor->hasRole(config('pos.super_admin_role'))) {
            return;
        }

        $held = $actor->getAllPermissions()->pluck('name')
            ->reject(fn (string $name): bool => str_starts_with($name, 'compliance.') || $name === 'pos.discount')
            ->all();
        $requested = $data['permissions'] ?? [];

        foreach ($data['roles'] as $roleName) {
            $role = Role::findByName($roleName, 'web');
            $requested = [
                ...$requested,
                ...$role->permissions->pluck('name')
                    ->reject(fn (string $name): bool => str_starts_with($name, 'compliance.') || $name === 'pos.discount')
                    ->all(),
            ];
        }

        abort_if(array_diff(array_unique($requested), $held), 403, 'You cannot grant permissions you do not hold.');
    }

    private function ensureAnotherSuperAdminExists(User $user): void
    {
        $remaining = User::role(config('pos.super_admin_role'))
            ->where('id', '!=', $user->getKey())
            ->where('is_active', true)
            ->lockForUpdate()
            ->exists();

        abort_unless($remaining, 422, 'The last active super administrator cannot be removed.');
    }

    private function accessSnapshot(User $user): array
    {
        return [
            'roles' => $user->getRoleNames()->sort()->values()->all(),
            'permissions' => $user->getDirectPermissions()->pluck('name')->sort()->values()->all(),
            'is_active' => $user->is_active,
        ];
    }

    private function audit(User $actor, User $subject, string $event, ?array $before): void
    {
        UserAccessAudit::create([
            'actor_id' => $actor->id,
            'subject_id' => $subject->id,
            'event' => $event,
            'before' => $before,
            'after' => $this->accessSnapshot($subject),
        ]);
    }
}
