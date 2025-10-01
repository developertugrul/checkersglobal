<?php

namespace App\Models\Agencies;

use App\Models\Reservations\Reservations;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AgencyWalletTransaction extends Model
{
    use HasFactory;

    protected $fillable = [
        'agency_id',
        'reservation_id',
        'type',
        'amount',
        'currency',
        'description',
        'transacted_at',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'transacted_at' => 'datetime',
    ];

    public function agency(): BelongsTo
    {
        return $this->belongsTo(Agencies::class, 'agency_id');
    }

    public function reservation(): BelongsTo
    {
        return $this->belongsTo(Reservations::class, 'reservation_id');
    }
}



