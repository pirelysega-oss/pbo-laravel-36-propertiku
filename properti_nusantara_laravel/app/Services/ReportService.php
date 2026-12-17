<?php

namespace App\Services;

use App\Domain\Reports\AdminPropertyReport;
use App\Domain\Reports\UserPropertyReport;
use App\Models\Property;

class ReportService
{
    public function forRole(string $role): array
    {
        $records = Property::with(['category', 'location', 'agent'])
            ->latest()
            ->get()
            ->toArray();

        $report = $role === 'admin'
            ? new AdminPropertyReport($records)
            : new UserPropertyReport($records);

        return $report->generate();
    }
}
