<?php

namespace App\Domain\Property;

class PropertyCode
{
    public static function generate(string $prefix = 'PRP'): string
    {
        $cleanPrefix = strtoupper(trim($prefix)) ?: 'PRP';

        return $cleanPrefix . '-' . now()->format('ymd') . '-' . strtoupper(substr(bin2hex(random_bytes(3)), 0, 6));
    }
}
