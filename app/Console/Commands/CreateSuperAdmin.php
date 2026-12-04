<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use Spatie\Permission\Models\Role;
use Throwable;

class CreateSuperAdmin extends Command
{
    protected $signature = 'pos:create-admin {--force : Create another super administrator}';

    protected $description = 'Create a super administrator account';

    public function handle(): int
    {
        $roleName = config('pos.super_admin_role');

        $role = Role::query()->where('name', $roleName)->where('guard_name', 'web')->first();

        if (! $role) {
            $this->components->error('The super administrator role does not exist. Seed permissions and roles before creating an account.');

            return self::FAILURE;
        }

        if (! $this->option('force') && $role->users()->exists()) {
            $this->components->error('A super administrator already exists. Use --force to create another.');

            return self::FAILURE;
        }

        $name = $this->ask('Name');
        $email = $this->ask('Email');

        try {
            $identity = validator(['name' => $name, 'email' => $email], [
                'name' => ['required', 'string', 'max:255'],
                'email' => ['required', 'email', 'max:255'],
            ])->validate();
        } catch (Throwable) {
            $this->components->error('Enter a name and a valid email address.');

            return self::FAILURE;
        }

        $email = mb_strtolower($identity['email']);

        if (User::where('email', $email)->exists()) {
            $this->components->error('That email address is already in use.');

            return self::FAILURE;
        }

        $password = $this->secret('Password (minimum 12 characters)');

        try {
            validator(['password' => $password], ['password' => ['required', Password::min(12)]])->validate();
        } catch (Throwable) {
            $this->components->error('The password must contain at least 12 characters.');

            return self::FAILURE;
        }

        $user = DB::transaction(function () use ($name, $email, $password, $roleName): User {
            $user = User::create([
                'name' => $name,
                'email' => $email,
                'password' => Hash::make($password),
                'is_active' => true,
            ]);
            $user->assignRole($roleName);

            return $user;
        });

        $this->components->info("Super administrator {$email} created.");

        return self::SUCCESS;
    }
}
