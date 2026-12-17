<?php

namespace App\Domain\Reports;

class AdminPropertyReport extends AbstractPropertyReport
{
    public function generate(): array
    {
        $summary = $this->summarizeRecords($this->records);

        return array_merge($summary, [
            'mode' => 'admin',
            'title' => 'Laporan Lengkap Inventaris Properti (Admin)',
            'total' => count($this->records),
            'records' => $this->records,
            'generated_at' => now()->toDateTimeString(),
        ]);
    }
}
