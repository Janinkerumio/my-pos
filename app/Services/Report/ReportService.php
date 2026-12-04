<?php

namespace App\Services\Report;

use App\Services\Report\Concerns\BuildsPaginatedReports;
use App\Services\Report\Concerns\BuildsPrintableReports;
use App\Services\Report\Concerns\BuildsReportSummaries;
use Carbon\CarbonImmutable;

class ReportService implements ReportServiceContract
{
    use BuildsPaginatedReports;
    use BuildsPrintableReports;
    use BuildsReportSummaries;

    public function filters(array $filters): array
    {
        $from = CarbonImmutable::parse($filters['from'] ?? now()->toDateString())->startOfDay();
        $to = CarbonImmutable::parse($filters['to'] ?? now()->toDateString())->endOfDay();

        return ['from' => $from->toDateString(), 'to' => $to->toDateString()];
    }
}
