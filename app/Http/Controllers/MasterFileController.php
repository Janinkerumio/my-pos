<?php

namespace App\Http\Controllers;

use App\Http\Requests\MasterFileDataRequest;
use App\Services\MasterFile\MasterFileService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class MasterFileController extends Controller
{
    public function index(Request $request, MasterFileService $masterFile): Response
    {
        return Inertia::render('MasterFile/Main', $masterFile->listing(
            $request->user(),
            $request->query('type'),
            $request->query(),
        ));
    }

    public function store(MasterFileDataRequest $request, string $type, MasterFileService $masterFile): RedirectResponse
    {
        $masterFile->create($request->user(), $type, $request->validated());

        return back()->with('success', 'Record created.');
    }

    public function update(MasterFileDataRequest $request, string $type, int $id, MasterFileService $masterFile): RedirectResponse
    {
        $masterFile->update($request->user(), $type, $id, $request->validated());

        return back()->with('success', 'Record updated.');
    }

    public function deactivate(Request $request, string $type, int $id, MasterFileService $masterFile): RedirectResponse
    {
        $masterFile->deactivate($request->user(), $type, $id);

        return back()->with('success', 'Record deactivated.');
    }
}
