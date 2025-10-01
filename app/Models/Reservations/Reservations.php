<?php

namespace App\Models\Reservations;

use App\Casts\Json;
use App\Casts\Decimal;
use App\Casts\Date;
use App\Casts\Time;
use App\Models\Agencies\Agencies;
use App\Models\Customers\Customers;
use App\Models\Settings\PromoCode;
use App\Models\Taxi\TaxiProvider;
use App\Models\User;
use App\Models\Vehicles\Vehicles;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Laravel\Scout\Searchable;
use App\Observers\Reservations\ReservationObserver;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;

#[ObservedBy(ReservationObserver::class)]
class Reservations extends Model
{
    use HasFactory;
    use Searchable;

    protected $fillable = [
        'unique_id',
        'user_id',
        'agency_id',
        'customer_id',
        'vehicle_id',
        'driver_id',
        'taxi_provider_id',
        'referrer_agency_id',
        'pickup_place_id',
        'dropoff_place_id',
        'pickup_address',
        'dropoff_address',
        'pickup_latitude',
        'pickup_longitude',
        'dropoff_latitude',
        'dropoff_longitude',
        'flight_number',
        'date_of_arrival',
        'time_of_arrival',
        'round_trip',
        'date_of_departure',
        'time_of_departure',
        'price',
        'tax',
        'discount_rate',
        'discount',
        'total_price',
        'currency',
        'commission_rate',
        'commission_amount',
        'is_commission_paid',
        'payment_status',
        'payment_method',
        'payment_date',
        'promo_code_id',
        'promo_code_discount',
        'extras',
        'passenger_count',
        'status',
        'agency_status',
        'provider_status',
        'approval_date',
        'approved_by',
        'parent_reservation_id',
        'show_in_providers',
        'show_in_agencies',
        'notes',
        'from_destination_id',
        'to_destination_id',
        'vehicle_type_id',
        'flight_number',
    ];

    protected $casts = [
        'pickup_latitude' => Decimal::class,
        'pickup_longitude' => Decimal::class,
        'dropoff_latitude' => Decimal::class,
        'dropoff_longitude' => Decimal::class,
        'date_of_arrival' => Date::class,
        'time_of_arrival' => Time::class,
        'date_of_departure' => Date::class,
        'time_of_departure' => Time::class,
        'price' => Decimal::class,
        'tax' => Decimal::class,
        'discount_rate' => Decimal::class,
        'discount' => Decimal::class,
        'total_price' => Decimal::class,
        'commission_rate' => Decimal::class,
        'commission_amount' => Decimal::class,
        'is_commission_paid' => 'boolean',
        'payment_date' => 'datetime',
        'promo_code_discount' => Decimal::class,
        'extras' => Json::class,
        'passenger_count' => 'integer',
        'round_trip' => 'boolean',
        'show_in_providers' => 'boolean',
        'show_in_agencies' => 'boolean',
        'notes' => Json::class,
        'approval_date' => 'datetime',
    ];

    /* ——— RELATIONS ——— */
    public function user(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function agency(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(Agencies::class, 'agency_id');
    }

    public function customer(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(Customers::class, 'customer_id');
    }

    public function vehicle(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(\App\Models\Vehicles\Vehicles::class, 'vehicle_id');
    }

    public function driver(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(User::class, 'driver_id');
    }

    public function taxiProvider(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(TaxiProvider::class, 'taxi_provider_id');
    }

    public function referrerAgency(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(Agencies::class, 'referrer_agency_id');
    }

    public function fromDestination(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(\App\Models\Destination\Destinations::class, 'from_destination_id');
    }

    public function toDestination(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(\App\Models\Destination\Destinations::class, 'to_destination_id');
    }

    public function vehicleType(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(\App\Models\Vehicles\VehicleType::class, 'vehicle_type_id');
    }

    public function promoCode(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(PromoCode::class, 'promo_code_id');
    }

    public function approvedBy(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function customerDetails(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(\App\Models\Reservations\ReservationCustomerDetail::class, 'reservation_id');
    }

    public function orderedProducts(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(\App\Models\Reservations\ReservationOrderedProduct::class, 'reservation_id');
    }

    public function rejects(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(ReservationRejects::class, 'reservation_id');
    }

    public function flightDetails(): \Illuminate\Database\Eloquent\Relations\HasOne
    {
        return $this->hasOne(ReservationFlightDetail::class, 'reservation_id');
    }

    public function paymentDetails(): \Illuminate\Database\Eloquent\Relations\HasOne
    {
        return $this->hasOne(ReservationPaymentDetail::class, 'reservation_id');
    }

    public function parentReservation(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(self::class, 'parent_reservation_id');
    }

    public function childReservations(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(self::class, 'parent_reservation_id');
    }

    public function petDetails(): \Illuminate\Database\Eloquent\Relations\HasOne
    {
        return $this->hasOne(ReservationPetDetail::class, 'reservation_id');
    }

    /* ——— HELPER METHODS ——— */

    /**
     * Rezervasyon durumunu kontrol et
     */
    public function isConfirmed(): bool
    {
        return $this->status === 'confirmed';
    }

    public function isPending(): bool
    {
        return $this->status === 'pending';
    }

    public function isCancelled(): bool
    {
        return $this->status === 'cancelled';
    }

    public function isCompleted(): bool
    {
        return $this->status === 'completed';
    }

    /**
     * Ödeme durumunu kontrol et
     */
    public function isPaid(): bool
    {
        return $this->payment_status === 'paid';
    }

    public function isPendingPayment(): bool
    {
        return $this->payment_status === 'pending';
    }

    /**
     * Gidiş-dönüş kontrolü
     */
    public function isRoundTrip(): bool
    {
        return $this->round_trip === true;
    }

    /**
     * Toplam fiyat hesapla (vergiler dahil)
     */
    public function getTotalPriceWithTax(): float
    {
        return $this->total_price + $this->tax;
    }

    /**
     * İndirim tutarını hesapla
     */
    public function getDiscountAmount(): float
    {
        return $this->price * ($this->discount_rate / 100);
    }

    /**
     * Komisyon tutarını hesapla
     */
    public function getCommissionAmount(): float
    {
        return $this->total_price * ($this->commission_rate / 100);
    }

    /**
     * Rezervasyon süresini hesapla (saat cinsinden)
     */
        public function getDurationInHours(): ?float
    {
        if (!$this->date_of_arrival || !$this->time_of_arrival || !$this->date_of_departure || !$this->time_of_departure) {
            return null;
        }

        $arrival = \Carbon\Carbon::parse($this->date_of_arrival . ' ' . $this->time_of_arrival);
        $departure = \Carbon\Carbon::parse($this->date_of_departure . ' ' . $this->time_of_departure);

        return $arrival->diffInHours($departure, false);
    }

    /**
     * Yaklaşan rezervasyon mu?
     */
    public function isUpcoming(): bool
    {
        if (!$this->date_of_arrival) return false;

        $arrivalDate = \Carbon\Carbon::parse($this->date_of_arrival);
        return $arrivalDate->isFuture();
    }

    /**
     * Bugünkü rezervasyon mu?
     */
    public function isToday(): bool
    {
        if (!$this->date_of_arrival) return false;

        $arrivalDate = \Carbon\Carbon::parse($this->date_of_arrival);
        return $arrivalDate->isToday();
    }

    /**
     * Rezervasyon özeti
     */
    public function getSummary(): string
    {
        $from = $this->pickup_address ?: 'Belirtilmemiş';
        $to = $this->dropoff_address ?: 'Belirtilmemiş';
        $date = $this->date_of_arrival ? \Carbon\Carbon::parse($this->date_of_arrival)->format('d.m.Y') : 'Belirtilmemiş';

        return "{$from} → {$to} ({$date})";
    }

    /**
     * Durum rengi (UI için)
     */
    public function getStatusColor(): string
    {
        return match($this->status) {
            'confirmed' => 'green',
            'pending' => 'yellow',
            'cancelled' => 'red',
            'completed' => 'blue',
            'delayed' => 'orange',
            default => 'gray'
        };
    }

    /**
     * Ödeme durumu rengi (UI için)
     */
    public function getPaymentStatusColor(): string
    {
        return match($this->payment_status) {
            'paid' => 'green',
            'pending' => 'yellow',
            'cancelled' => 'red',
            default => 'gray'
        };
    }
}
