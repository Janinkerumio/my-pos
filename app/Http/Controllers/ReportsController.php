<?php

namespace App\Http\Controllers;

use App\Http\Requests\ReportsIndexRequest;
use App\Models\StoreProfile;
use App\Services\Report\ReportServiceContract;
use Illuminate\View\View;
use Inertia\Inertia;
use Inertia\Response;

class ReportsController extends Controller
{
    public function index(ReportsIndexRequest $request, ReportServiceContract $reports): Response
    {
        $filters = $reports->filters($request->validated());
        $reportKey = $request->validated('report');

        if ($reportKey) {
            return Inertia::render('Reports/Detail', [
                'filters' => $filters,
                'reportKey' => $reportKey,
                'results' => $reports->report($reportKey, $filters, $request->user()),
                'summary' => $reports->summaryNumbers($reportKey, $filters, $request->user()),
            ]);
        }

        return Inertia::render('Reports/Main', ['filters' => $filters]);
    }

    public function print(ReportsIndexRequest $request, ReportServiceContract $reports): View
    {
        $filters = $request->validated();
        $reportKey = $filters['report'] ?? null;
        abort_unless(is_string($reportKey), 404);

        $store = StoreProfile::current();

        return view('reports.print', [
            'store' => [
                'name' => $store?->name ?: config('app.name'),
                'address' => $store?->address ?: '—',
                'owner' => $store?->owner_name ?: '—',
            ],
            'report' => $reports->printableReport($reportKey, $filters, $request->user()),
            'generatedBy' => $request->user()->name,
            'generatedAt' => now(),
        ]);
    }
}
