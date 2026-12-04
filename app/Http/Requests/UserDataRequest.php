<?php

namespace App\Http\Requests;

use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class UserDataRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('users.manage') ?? false;
    }

    public function rules(): array
    {
        $user = $this->route('user');
        $isUpdate = $user instanceof User;
        $allowedPermissions = collect(config('permissions.modules'))
            ->flatMap(fn (array $actions, string $module): array => array_map(
                fn (string $action): string => "{$module}.{$action}",
                $actions,
            ))
            ->all();

        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($isUpdate ? $user->id : null)],
            'roles' => ['required', 'array', 'min:1'],
            'roles.*' => ['required', 'string', Rule::in(array_keys(config('permissions.roles')))],
            'permissions' => ['present', 'array'],
            'permissions.*' => [
                'required',
                'string',
                Rule::in($allowedPermissions),
                Rule::exists('permissions', 'name')->where('guard_name', 'web'),
            ],
            'pin' => ['nullable', 'digits_between:4,8'],
            'is_active' => [$isUpdate ? 'required' : 'sometimes', 'boolean'],
            'password' => [$isUpdate ? 'nullable' : 'required', Password::min(12)],
        ];
    }
}
