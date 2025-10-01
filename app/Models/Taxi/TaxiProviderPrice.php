<?php

namespace App\Models\Taxi;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TaxiProviderPrice extends Model
{
    use HasFactory;

    protected $fillable = [
        'taxi_provider_id',
        'from_location_id',
        'to_location_id',
        'vehicle_type_id',
        'is_round_trip',
        'price',
        'currency',
    ];

    public function taxiProvider(): BelongsTo
    {
        return $this->belongsTo(TaxiProvider::class, 'taxi_provider_id');
    }
}


