<?php

namespace App\Services;

use App\Domain\Property\SmartMatcher;
use App\Models\Property;

class SmartMatchingService
{
    public function recommend(array $criteria = [], int $limit = 9): array
    {
        $matcher = new SmartMatcher($criteria);

        $properties = Property::with(['category', 'location', 'agent'])
            ->where('status', 'tersedia')
            ->latest()
            ->get();

        $evaluated = $properties
            ->map(fn (Property $property) => $matcher->evaluate($property))
            ->sortByDesc('score')
            ->values();

        return [
            'has_criteria' => $matcher->hasActiveCriteria(),
            'total_candidates' => $properties->count(),
            'recommendations' => $evaluated->take($limit)->all(),
        ];
    }
}

