<?php

namespace App\Http\Controllers;

use App\Http\Requests\UserDataRequest;
use App\Http\Requests\UserIndexRequest;
use App\Models\User;
use App\Services\User\UserManagementService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class UsersController extends Controller
{
    public function index(UserIndexRequest $request, UserManagementService $users): Response
    {
        $actor = $request->user();
        $search = trim($request->validated('search') ?? '');

        return Inertia::render('Users/Main', $users->listing($actor, $search));
    }

    public function store(UserDataRequest $request, UserManagementService $users): RedirectResponse
    {
        $users->create($request->user(), $request->validated());

        return back()->with('success', 'User created.');
    }

    public function update(UserDataRequest $request, User $user, UserManagementService $users): RedirectResponse
    {
        $users->update($request->user(), $user, $request->validated());

        return back()->with('success', 'User updated.');
    }

    public function deactivate(Request $request, User $user, UserManagementService $users): RedirectResponse
    {
        $users->deactivate($request->user(), $user);

        return back()->with('success', 'User deactivated.');
    }
}
