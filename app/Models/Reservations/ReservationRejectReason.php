<?php

namespace App\Models\Reservations;

use App\Casts\Json;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ReservationRejectReason extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'is_active',
    ];

    protected $casts = [
        'name' => Json::class,
        'is_active' => 'boolean',
    ];

    /* ——— RELATIONS ——— */
    public function reservationRejects(): HasMany
    {
        return $this->hasMany(ReservationRejects::class, 'reject_reason_id');
    }
}
