<?php

namespace App\Models\Reservations;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ReservationCustomerDetail extends Model
{
    use HasFactory;

    protected $fillable = [
        'reservation_id',
        'customer_id',
        'first_name',
        'last_name',
        'email',
        'phone',
        'phone2',
        'driver_contact',
        'whatsapp',
        'telegram',
        'viber',
    ];

    protected $casts = [
        'driver_contact' => 'boolean',
        'whatsapp' => 'boolean',
        'telegram' => 'boolean',
        'viber' => 'boolean',
    ];

    /* ——— RELATIONS ——— */
    public function reservation(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(\App\Models\Reservations\Reservations::class, 'reservation_id');
    }

    public function customer(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(\App\Models\User::class, 'customer_id');
    }
}
