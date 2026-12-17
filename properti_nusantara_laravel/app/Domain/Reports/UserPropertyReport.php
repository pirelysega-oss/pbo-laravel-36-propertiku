<?php

namespace App\Domain\Reports;

class UserPropertyReport extends AbstractPropertyReport
{
    public function generate(): array
    {
        $availableRecords = array_values(array_filter(
            $this->records,
            fn ($row) => ($row['status'] ?? '') === 'tersedia'
        ));
        $sliced = array_slice($availableRecords, 0, 5);
        $summary = $this->summarizeRecords($availableRecords);

        return array_merge($summary, [
            'mode' => 'user',
            'title' => 'Ringkasan Properti Tersedia (Pengguna)',
            'total' => count($availableRecords),
            'records' => $sliced,
            'generated_at' => now()->toDateTimeString(),
        ]);
    }
}
