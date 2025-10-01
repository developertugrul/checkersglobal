<?php

namespace App\Models\Reservations;

use App\Casts\Decimal;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ReservationPetDetail extends Model
{
    use HasFactory;

    protected $fillable = [
        'reservation_id',
        'has_pet',
        'pet_type',
        'pet_breed',
        'pet_name',
        'pet_count',
        'pet_weight',
        'pet_crate_required',
        'pet_notes',
        'pet_special_requirements',
    ];

    protected $casts = [
        'has_pet' => 'boolean',
        'pet_crate_required' => 'boolean',
        'pet_count' => 'integer',
        'pet_weight' => Decimal::class,
    ];

    public function reservation(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(Reservations::class, 'reservation_id');
    }
}
