<?php

namespace App\Domain\Reports;

use App\Contracts\Reportable;
use App\Traits\HasFormattedPrice;

abstract class AbstractPropertyReport implements Reportable
{
    use HasFormattedPrice;

    public function __construct(protected array $records)
    {
    }

    abstract public function generate(): array;

    protected function summarizeRecords(array $records): array
    {
        $totalValue = array_sum(array_map(fn ($row) => (float) ($row['price'] ?? 0), $records));
        $available = count(array_filter($records, fn ($row) => ($row['status'] ?? '') === 'tersedia'));
        $sold = count(array_filter($records, fn ($row) => ($row['status'] ?? '') === 'terjual'));
        $rented = count(array_filter($records, fn ($row) => ($row['status'] ?? '') === 'disewa'));

        return [
            'total_value' => $totalValue,
            'formatted_total_value' => $this->formatRupiah($totalValue),
            'available_count' => $available,
            'sold_count' => $sold,
            'rented_count' => $rented,
        ];
    }
}
