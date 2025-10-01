<?php

namespace App\Models\Reservations;

use App\Casts\Date;
use App\Casts\Time;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ReservationFlightDetail extends Model
{
    use HasFactory;

    protected $fillable = [
        'reservation_id',
        'flight_number',
        'airline',
        'arrival_date',
        'arrival_time',
        'departure_flight_number',
        'departure_airline',
        'departure_date',
        'departure_time',
        'terminal',
        'gate',
        'notes',
    ];

    protected $casts = [
        'arrival_date' => Date::class,
        'arrival_time' => Time::class,
        'departure_date' => Date::class,
        'departure_time' => Time::class,
    ];

    /* ——— RELATIONS ——— */
    public function reservation(): BelongsTo
    {
        return $this->belongsTo(Reservations::class, 'reservation_id');
    }
}
