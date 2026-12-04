<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\PinLoginRequest;
use App\Services\Auth\PinAuthenticator;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;
use Inertia\Response;

class PinLoginController extends Controller
{
    public function create(): Response
    {
        return Inertia::render('auth/PinLogin');
    }

    public function store(PinLoginRequest $request, PinAuthenticator $authenticator): RedirectResponse
    {
        $data = $request->validated();
        $user = $authenticator->authenticate($data['email'], $data['pin'], $request->ip());
        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->intended(route($user->landingRoute()));
    }
}
