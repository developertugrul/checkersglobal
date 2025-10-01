<?php

namespace App\Models\Reservations;

use App\Casts\Decimal;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ReservationOrderedProduct extends Model
{
    use HasFactory;

    protected $fillable = [
        'product_id',
        'quantity',
        'price',
        'reservation_id',
    ];

    protected $casts = [
        'quantity' => 'integer',
        'price' => Decimal::class,
    ];

    /* ——— RELATIONS ——— */
    public function product(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(\App\Models\Extras\Products::class, 'product_id');
    }

    public function reservation(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(\App\Models\Reservations\Reservations::class, 'reservation_id');
    }
}
