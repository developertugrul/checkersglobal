<?php

namespace App\Models\Taxi;

use App\Models\User;
use App\Models\Taxi\TaxiProviderWallet;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use App\Observers\Taxi\TaxiProviderObserver;
use Illuminate\Database\Eloquent\Relations\HasOne;

#[ObservedBy(TaxiProviderObserver::class)]
class TaxiProvider extends Model
{
    use HasFactory;

    protected $fillable = [
        'owner_id',
        'referrer_id',
        'unique_referrer_code',
        'name',
        'is_approved',
        'is_active',
    ];

    protected $casts = [
        'is_approved' => 'boolean',
        'is_active' => 'boolean',
    ];

    public function owner()
    {
        return $this->belongsTo(User::class, 'owner_id');
    }

    public function referrerAgency()
    {
        return $this->belongsTo(\App\Models\Agencies\Agencies::class, 'referrer_id');
    }

    public function vehicles()
    {
        return $this->hasMany(\App\Models\Vehicles\Vehicles::class, 'taxi_provider_id');
    }

    public function reservations()
    {
        return $this->hasMany(\App\Models\Reservations\Reservations::class, 'taxi_provider_id');
    }

    public function photoGalleries()
    {
        return $this->hasMany(\App\Models\Files\Images\PhotoGallery::class, 'taxi_provider_id');
    }

    public function generalInfo()
    {
        return $this->hasMany(\App\Models\Taxi\Info\TaxiProviderGeneralInfo::class, 'taxi_provider_id');
    }

    public function reservationRejects()
    {
        return $this->hasMany(\App\Models\Reservations\ReservationRejects::class, 'taxi_provider_id');
    }

    public function wallet(): HasOne
    {
        return $this->hasOne(TaxiProviderWallet::class, 'taxi_provider_id');
    }
}
