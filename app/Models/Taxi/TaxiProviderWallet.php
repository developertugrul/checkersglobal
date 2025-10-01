<?php

namespace App\Models\Taxi;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TaxiProviderWallet extends Model
{
    use HasFactory;

    protected $fillable = [
        'taxi_provider_id', 'balance', 'currency'
    ];

    protected $casts = [
        'balance' => 'decimal:2',
    ];

    public function taxiProvider(): BelongsTo
    {
        return $this->belongsTo(TaxiProvider::class, 'taxi_provider_id');
    }
}


