<?php
namespace App\Traits;
trait HasFormattedPrice {
    public function formatRupiah(float|int|string $amount): string {
        return 'Rp ' . number_format((float) $amount, 0, ',', '.');
    }
}
