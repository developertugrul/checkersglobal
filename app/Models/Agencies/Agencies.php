<?php

namespace App\Models\Agencies;

use App\Casts\Decimal;
use App\Models\Customers\Customers;
use App\Models\Files;
use App\Models\Reservations\ReservationRejects;
use App\Models\Reservations\Reservations;
use App\Models\Agencies\AgencyWallet;
use App\Models\Taxi\TaxiProvider;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;
use Laravel\Scout\Searchable;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use App\Observers\Agencies\AgencyObserver;

#[ObservedBy(AgencyObserver::class)]
class Agencies extends Model
{
    use HasFactory;
    use SoftDeletes;
    use Searchable;

    protected $fillable = [
        'owner_id',          // user fk
        'location_id',       // 🔄 tek FK → locations
        'referrer_id',
        'unique_referrer_code',
        'commission_rate',
        'name',
        'is_active',
        'is_approved',
        'can_borrow',
        'debt_limit',
        'current_debt',
        'payment_period'
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'is_approved' => 'boolean',
        'can_borrow' => 'boolean',
        'commission_rate' => Decimal::class,
        'debt_limit' => Decimal::class,
        'current_debt' => Decimal::class,
    ];

    public function owner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'owner_id');
    }

    // public function location(): BelongsTo { return $this->belongsTo(Locations::class,'location_id'); }

    public function referrer(): BelongsTo
    {
        return $this->belongsTo(__CLASS__, 'referrer_id');
    }

    public function agencies(): HasMany
    {
        return $this->hasMany(__CLASS__, 'referrer_id');
    }

    public function customers(): HasMany
    {
        return $this->hasMany(Customers::class, 'agency_id');
    }

    public function reservations(): HasMany
    {
        return $this->hasMany(Reservations::class, 'agency_id');
    }

    public function referrerReservations(): HasMany
    {
        return $this->hasMany(Reservations::class, 'referrer_agency_id');
    }

    public function photoGalleries(): HasMany
    {
        return $this->hasMany(Files\Images\PhotoGallery::class, 'agency_id');
    }

    public function generalInfo(): HasOne
    {
        return $this->hasOne(\App\Models\Agencies\Info\AgencyGeneralInfo::class, 'agency_id');
    }

    public function wallet(): HasOne
    {
        return $this->hasOne(AgencyWallet::class, 'agency_id');
    }

    public function reservationRejects(): HasMany
    {
        return $this->hasMany(ReservationRejects::class, 'agency_id');
    }

    public function referredTaxiProviders(): HasMany
    {
        return $this->hasMany(TaxiProvider::class, 'referrer_id');
    }

    public function getScoutKey(): string
    {
        return $this->id;
    }

    public function getScoutKeyName(): string
    {
        return 'name';
    }

    public function searchableAs(): string
    {
        return 'agencies';
    }

    public function toSearchableArray(): array
    {
        return $this->toArray();
    }

    public function shouldBeSearchable(): bool
    {
        return $this->is_active;
    }

    public function getSearchResult(): string
    {
        return route('agencies.show', $this->id);
    }

    public function getSearchResultTitle(): string
    {
        return $this->name;
    }

    public function getSearchResultSubtitle(): string
    {
        return $this->generalInfo?->email ?? '';
    }

    public function getSearchResultDescription(): string
    {
        return $this->generalInfo?->phone ?? '';
    }

}
