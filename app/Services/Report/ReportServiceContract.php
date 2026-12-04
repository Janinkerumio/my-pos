<?php

namespace App\Services\Report;

use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

interface ReportServiceContract
{
    public function filters(array $filters): array;

    public function report(string $key, array $filters, User $user): LengthAwarePaginator;

    public function printableReport(string $key, array $filters, User $user): array;

    public function summaryNumbers(string $key, array $filters, User $user): array;
}
