<?php
declare(strict_types=1);

namespace App\Models\Destination;

use Illuminate\Database\Eloquent\Model;

class PeakHourPrice extends Model
{
    protected $table = 'peak_hour_prices';

    protected $fillable = [
        'from_location_id',
        'to_location_id',
        'vehicle_type_id',
        'company_id',
        'is_round_trip',
        'currency',
        'price',
        'window_type',
        'start_at',
        'end_at',
        'weekday',
        'time_start',
        'time_end',
        'active_from_date',
        'active_to_date',
        'priority',
    ];

    protected $casts = [
        'is_round_trip'    => 'boolean',
        'price'            => 'decimal:2',
        'start_at'         => 'datetime',
        'end_at'           => 'datetime',
        'active_from_date' => 'date',
        'active_to_date'   => 'date',
    ];
}
