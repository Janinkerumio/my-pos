<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;

#[Fillable(['name', 'email', 'password', 'pin', 'is_active'])]
#[Hidden(['password', 'remember_token', 'pin'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, HasRoles, Notifiable;

    public function scopeManagementListing(Builder $query, string $search = ''): Builder
    {
        return $query->with(['roles:id,name', 'permissions:id,name'])
            ->when($search !== '', fn (Builder $query): Builder => $query->where(
                fn (Builder $query): Builder => $query->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%"),
            ))->orderBy('name');
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'pin' => 'hashed',
            'is_active' => 'boolean',
        ];
    }

    public function landingRoute(): string
    {
        foreach (config('permissions.landing', []) as $permission => $route) {
            if ($this->hasPermissionTo($permission)) {
                return $route;
            }
        }

        return 'app.no-access';
    }

    public function deactivate(): void
    {
        $this->update(['is_active' => false]);
    }

    /** @param array{name: string, email: string} $attributes */
    public function updateProfileInformation(array $attributes): void
    {
        $this->fill($attributes);

        if ($this->isDirty('email')) {
            $this->email_verified_at = null;
        }

        $this->save();
    }

    public function updatePassword(string $password): void
    {
        $this->forceFill(['password' => $password])->save();
    }
}
