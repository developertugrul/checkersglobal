<?php

namespace App\Models\Reservations;

use App\Casts\Decimal;
use App\Casts\Json;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ReservationPaymentDetail extends Model
{
    use HasFactory;

    protected $fillable = [
        'reservation_id',
        'payment_method',
        'payment_status',
        'amount',
        'currency',
        'transaction_id',
        'payment_gateway',
        'payment_data',
        'paid_at',
        'notes',
        'refunded_amount',
        'refunded_at',
        'refund_transaction_id',
        'refund_data',
    ];

    protected $casts = [
        'payment_data' => Json::class,
        'amount' => Decimal::class,
        'paid_at' => 'datetime',
        'refund_data' => Json::class,
        'refunded_amount' => Decimal::class,
        'refunded_at' => 'datetime',
    ];

    public function reservation(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(Reservations::class, 'reservation_id');
    }
}
