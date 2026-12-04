<?php

namespace App\Services\Auth;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\ValidationException;

class PinAuthenticator
{
    public function authenticate(string $email, string $pin, string $ip): User
    {
        $key = mb_strtolower($email).'|'.$ip;

        if (RateLimiter::tooManyAttempts('pin-login:'.$key, 5)) {
            throw ValidationException::withMessages(['email' => 'Too many attempts. Try again shortly.']);
        }

        $user = User::query()->where('email', $email)->where('is_active', true)->first();

        if (! $user || ! $user->pin || ! Hash::check($pin, $user->pin)) {
            RateLimiter::hit('pin-login:'.$key, 60);
            throw ValidationException::withMessages(['pin' => 'These credentials do not match our records.']);
        }

        RateLimiter::clear('pin-login:'.$key);

        return $user;
    }
}
