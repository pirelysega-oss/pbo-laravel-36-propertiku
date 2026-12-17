<?php

namespace App\Domain\Property;

use App\Exceptions\InvalidPropertyOperationException;
use App\Models\Property;

class SmartMatcher
{
    private ?float $minBudget;
    private ?float $maxBudget;
    private ?string $type;
    private ?int $categoryId;
    private ?string $city;
    private ?int $minBedrooms;
    private ?int $minBathrooms;
    private ?float $minArea;

    public function __construct(array $criteria = [])
    {
        $this->minBudget = isset($criteria['min_budget']) && $criteria['min_budget'] !== '' ? (float) $criteria['min_budget'] : null;
        $this->maxBudget = isset($criteria['max_budget']) && $criteria['max_budget'] !== '' ? (float) $criteria['max_budget'] : null;
        $this->type = isset($criteria['type']) && $criteria['type'] !== '' ? (string) $criteria['type'] : null;
        $this->categoryId = isset($criteria['category_id']) && $criteria['category_id'] !== '' ? (int) $criteria['category_id'] : null;
        $this->city = isset($criteria['city']) && trim((string) $criteria['city']) !== '' ? trim((string) $criteria['city']) : null;
        $this->minBedrooms = isset($criteria['min_bedrooms']) && $criteria['min_bedrooms'] !== '' ? (int) $criteria['min_bedrooms'] : null;
        $this->minBathrooms = isset($criteria['min_bathrooms']) && $criteria['min_bathrooms'] !== '' ? (int) $criteria['min_bathrooms'] : null;
        $this->minArea = isset($criteria['min_area']) && $criteria['min_area'] !== '' ? (float) $criteria['min_area'] : null;

        $this->validateCriteria();
    }

    private function validateCriteria(): void
    {
        if ($this->minBudget !== null && $this->minBudget < 0) {
            throw new InvalidPropertyOperationException('Budget minimal tidak boleh negatif.');
        }

        if ($this->maxBudget !== null && $this->maxBudget <= 0) {
            throw new InvalidPropertyOperationException('Budget maksimal harus lebih dari nol.');
        }

        if ($this->minBudget !== null && $this->maxBudget !== null && $this->minBudget > $this->maxBudget) {
            throw new InvalidPropertyOperationException('Budget minimal tidak boleh lebih besar daripada budget maksimal.');
        }

        if ($this->type !== null && !in_array($this->type, ['dijual', 'disewa'], true)) {
            throw new InvalidPropertyOperationException('Jenis transaksi Smart Matching tidak valid.');
        }

        if ($this->minBedrooms !== null && $this->minBedrooms < 0) {
            throw new InvalidPropertyOperationException('Jumlah kamar tidur minimal tidak valid.');
        }

        if ($this->minBathrooms !== null && $this->minBathrooms < 0) {
            throw new InvalidPropertyOperationException('Jumlah kamar mandi minimal tidak valid.');
        }

        if ($this->minArea !== null && $this->minArea <= 0) {
            throw new InvalidPropertyOperationException('Luas minimal harus lebih dari nol.');
        }
    }

    public function hasActiveCriteria(): bool
    {
        return $this->minBudget !== null
            || $this->maxBudget !== null
            || $this->type !== null
            || $this->categoryId !== null
            || $this->city !== null
            || $this->minBedrooms !== null
            || $this->minBathrooms !== null
            || $this->minArea !== null;
    }

    public function evaluate(Property $property): array
    {
        $earned = 0.0;
        $possible = 0.0;
        $reasons = [];
        $notes = [];
        $price = (float) $property->price;

        if ($this->minBudget !== null || $this->maxBudget !== null) {
            $possible += 35;
            $aboveMin = $this->minBudget === null || $price >= $this->minBudget;
            $belowMax = $this->maxBudget === null || $price <= $this->maxBudget;

            if ($aboveMin && $belowMax) {
                $earned += 35;
                $reasons[] = 'Harga sesuai rentang budget Anda';
            } elseif ($this->maxBudget !== null && $price <= $this->maxBudget * 1.15 && $aboveMin) {
                $earned += 18;
                $notes[] = 'Harga sedikit di atas budget (<= 15%)';
            } else {
                $notes[] = 'Harga di luar target budget';
            }
        }

        if ($this->city !== null) {
            $possible += 25;
            $propertyCity = strtolower((string) ($property->location?->city ?? ''));
            if ($propertyCity === strtolower($this->city)) {
                $earned += 25;
                $reasons[] = 'Lokasi tepat di ' . ($property->location?->city ?? $this->city);
            } else {
                $notes[] = 'Berada di kota lain (' . ($property->location?->city ?? '-') . ')';
            }
        }

        if ($this->type !== null) {
            $possible += 15;
            if ($property->type === $this->type) {
                $earned += 15;
                $reasons[] = 'Jenis properti sesuai (' . ucfirst($property->type) . ')';
            } else {
                $notes[] = 'Jenis properti berbeda (' . ucfirst($property->type) . ')';
            }
        }

        if ($this->categoryId !== null) {
            $possible += 10;
            if ((int) $property->category_id === $this->categoryId) {
                $earned += 10;
                $reasons[] = 'Kategori sesuai (' . ($property->category?->name ?? '-') . ')';
            } else {
                $notes[] = 'Kategori berbeda (' . ($property->category?->name ?? '-') . ')';
            }
        }

        if ($this->minBedrooms !== null) {
            $possible += 6;
            $bedrooms = (int) ($property->bedrooms ?? 0);
            if ($bedrooms >= $this->minBedrooms) {
                $earned += 6;
                $reasons[] = $bedrooms . ' kamar tidur memenuhi kebutuhan';
            } else {
                $notes[] = 'Kamar tidur di bawah target (' . $bedrooms . ' KT)';
            }
        }

        if ($this->minBathrooms !== null) {
            $possible += 4;
            $bathrooms = (int) ($property->bathrooms ?? 0);
            if ($bathrooms >= $this->minBathrooms) {
                $earned += 4;
                $reasons[] = $bathrooms . ' kamar mandi memenuhi kebutuhan';
            } else {
                $notes[] = 'Kamar mandi di bawah target (' . $bathrooms . ' KM)';
            }
        }

        if ($this->minArea !== null) {
            $possible += 5;
            $area = (float) ($property->area ?? 0);
            if ($area >= $this->minArea) {
                $earned += 5;
                $reasons[] = 'Luas ' . number_format($area, 0, ',', '.') . ' m² memadai';
            } else {
                $notes[] = 'Luas lebih kecil dari target';
            }
        }

        if ($possible <= 0) {
            $percentage = $property->status === 'tersedia' ? 85 : 50;
            $reasons[] = 'Properti tersedia di katalog ' . ($property->location?->city ?? '');
        } else {
            $percentage = (int) round(($earned / $possible) * 100);
        }

        $monthlyEstimate = $property->type === 'dijual'
            ? InstallmentCalculator::monthly($price)
            : $price;

        return [
            'property' => $property,
            'score' => $percentage,
            'label' => $percentage >= 80 ? 'Sangat Cocok' : ($percentage >= 55 ? 'Cukup Cocok' : 'Alternatif'),
            'badge_class' => $percentage >= 80 ? 'text-bg-success' : ($percentage >= 55 ? 'text-bg-warning' : 'text-bg-secondary'),
            'reasons' => $reasons,
            'notes' => $notes,
            'monthly_estimate' => $monthlyEstimate,
        ];
    }
}

