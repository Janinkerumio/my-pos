<?php

namespace App\Http\Controllers\Settings;

use App\Http\Controllers\Controller;
use App\Http\Requests\Settings\StoreProfileUpdateRequest;
use App\Services\Settings\StoreProfileService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class StoreProfileController extends Controller
{
    public function edit(Request $request, StoreProfileService $storeProfile): Response
    {
        abort_unless($request->user()->can('settings.store-profile'), 403);

        return Inertia::render('settings/Store', [
            'store' => $storeProfile->settings(),
        ]);
    }

    public function update(StoreProfileUpdateRequest $request, StoreProfileService $storeProfile): RedirectResponse
    {
        $storeProfile->update($request->validated());
        Inertia::flash('toast', ['type' => 'success', 'message' => 'Store information updated.']);

        return to_route('store-profile.edit');
    }
}
