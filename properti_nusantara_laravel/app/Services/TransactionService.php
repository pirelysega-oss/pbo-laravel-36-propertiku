<?php

namespace App\Services;

use App\Domain\Property\PropertyCode;
use App\Domain\Property\PropertyListing;
use App\Exceptions\InvalidPropertyOperationException;
use App\Models\Property;
use App\Models\Transaction;
use Illuminate\Support\Facades\DB;

class TransactionService
{
    public function create(array $data): Transaction
    {
        return DB::transaction(function () use ($data) {
            $property = Property::findOrFail($data['property_id']);

            $this->syncPropertyStatusOnCompletion($property, $data['status']);

            return Transaction::create($data + [
                'transaction_code' => PropertyCode::generate('TRX'),
            ]);
        });
    }

    public function update(Transaction $transaction, array $data): Transaction
    {
        return DB::transaction(function () use ($transaction, $data) {
            $property = Property::findOrFail($data['property_id']);

            if ($transaction->status !== 'selesai' && $data['status'] === 'selesai') {
                $this->syncPropertyStatusOnCompletion($property, $data['status']);
            }

            $payload = $data;
            if (empty($transaction->transaction_code)) {
                $payload['transaction_code'] = PropertyCode::generate('TRX');
            }

            $transaction->update($payload);

            return $transaction->refresh();
        });
    }

    private function syncPropertyStatusOnCompletion(Property $property, string $transactionStatus): void
    {
        if ($transactionStatus !== 'selesai') {
            return;
        }

        $listing = new PropertyListing($property->title, (float) $property->price, $property->status);

        if ($property->type === 'disewa') {
            $listing->markAsRented();
        } else {
            $listing->markAsSold();
        }

        $property->update(['status' => $listing->getStatus()]);
    }
}

