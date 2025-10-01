<?php

namespace App\Models\Reservations;

use App\Models\Agencies\Agencies;
use App\Models\Customers\Customers;
use App\Models\Taxi\TaxiProvider;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ReservationRejects extends Model
{
    use HasFactory;

    protected $fillable = [
        'reservation_id',
        'reject_reason_id',
        'employee_id',
        'customer_id',
        'taxi_provider_id',
        'agency_id',
        'vehicle_id',
        'driver_id',
    ];

    /* ——— RELATIONS ——— */
    public function reservation(): BelongsTo
    {
        return $this->belongsTo(Reservations::class, 'reservation_id');
    }

    public function rejectReason(): BelongsTo
    {
        return $this->belongsTo(ReservationRejectReason::class, 'reject_reason_id');
    }

    public function employee(): BelongsTo
    {
        return $this->belongsTo(User::class, 'employee_id');
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customers::class, 'customer_id');
    }

    public function taxiProvider(): BelongsTo
    {
        return $this->belongsTo(TaxiProvider::class, 'taxi_provider_id');
    }

    public function agency(): BelongsTo
    {
        return $this->belongsTo(Agencies::class, 'agency_id');
    }

    public function vehicle(): BelongsTo
    {
        return $this->belongsTo(\App\Models\Vehicles\Vehicles::class, 'vehicle_id');
    }

    public function driver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'driver_id');
    }
}
