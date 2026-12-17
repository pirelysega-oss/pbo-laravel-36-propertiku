<?php

namespace App\Domain\Property;

use App\Exceptions\InvalidPropertyOperationException;
use Carbon\Carbon;

class PropertyInquiry
{
    public function __construct(
        private int $propertyId,
        private int $userId,
        private string $visitDate
    ) {
    }

    public function validate(): bool
    {
        if ($this->propertyId < 1 || $this->userId < 1) {
            throw new InvalidPropertyOperationException('Data pengajuan tidak valid.');
        }

        if (Carbon::parse($this->visitDate)->startOfDay()->lt(Carbon::today())) {
            throw new InvalidPropertyOperationException('Tanggal survei tidak boleh di masa lalu.');
        }

        return true;
    }
}
