<?php

namespace App\Models;

use App\Traits\HasFormattedPrice;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Transaction extends Model
{
    use HasFormattedPrice;

    protected $fillable = [
        'transaction_code',
        'user_id',
        'property_id',
        'amount',
        'transaction_date',
        'status',
        'notes',
    ];

    protected $casts = [
        'transaction_date' => 'date',
        'amount' => 'decimal:2',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function property(): BelongsTo
    {
        return $this->belongsTo(Property::class);
    }

    public function getFormattedAmountAttribute(): string
    {
        return $this->formatRupiah($this->amount ?? 0);
    }
}
