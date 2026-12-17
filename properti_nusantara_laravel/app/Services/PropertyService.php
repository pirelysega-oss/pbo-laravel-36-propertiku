<?php

namespace App\Services;

use App\Domain\Property\PropertyCode;
use App\Domain\Property\PropertyListing;
use App\Exceptions\InvalidPropertyOperationException;
use App\Models\Property;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class PropertyService
{
    public function create(array $data, int $agentId): Property
    {
        try {
            $listing = new PropertyListing(
                $data['title'],
                (float) $data['price'],
                $data['status'] ?? 'tersedia'
            );

            return DB::transaction(fn () => Property::create($data + [
                'code' => PropertyCode::generate('PRP'),
                'slug' => Str::slug($listing->getTitle()) . '-' . Str::lower(Str::random(5)),
                'agent_id' => $agentId,
            ]));
        } catch (InvalidPropertyOperationException $e) {
            throw $e;
        }
    }

    public function update(Property $property, array $data): Property
    {
        try {
            $listing = new PropertyListing(
                $data['title'],
                (float) $data['price'],
                $data['status'] ?? $property->status
            );

            return DB::transaction(function () use ($property, $data, $listing) {
                $payload = $data + [
                    'slug' => Str::slug($listing->getTitle()) . '-' . $property->id,
                ];

                if (empty($property->code)) {
                    $payload['code'] = PropertyCode::generate('PRP');
                }

                $property->update($payload);

                return $property->refresh();
            });
        } catch (InvalidPropertyOperationException $e) {
            throw $e;
        }
    }
}
