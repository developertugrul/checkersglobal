<?php

namespace App\Models\Destination;

use App\Casts\Decimal;
use App\Models\Vehicles\VehicleType;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Translatable\HasTranslations;

class PriceLists extends Model
{
    use HasFactory, SoftDeletes, HasTranslations;

    protected $table = 'price_lists';

    protected $fillable = [
        'from_location_id',
        'to_location_id',
        'vehicle_type_id',
        'is_round_trip',
        'tourism_agency_price',
        'taxi_provider_price',
        'waiting_minutes',
        'image',
        'voucher_note',
    ];

    protected $casts = [
        'is_round_trip' => 'boolean',
        'tourism_agency_price' => Decimal::class,
        'taxi_provider_price' => Decimal::class,
        'waiting_minutes' => 'integer',
        'voucher_note' => 'array',
    ];

    public $translatable = ['voucher_note'];

    /* ——— RELATIONS ——— */
    public function fromLocation()
    {
        return $this->belongsTo(Destinations::class, 'from_location_id');
    }

    public function toLocation()
    {
        return $this->belongsTo(Destinations::class, 'to_location_id');
    }

    public function vehicleType()
    {
        return $this->belongsTo(VehicleType::class);
    }

    /* ——— SCOPES ——— */
    public function scopeLatestPerCombo($q)
    {
        return $q->whereRaw(
            'price_lists.id IN (
                SELECT MAX(id)
                FROM price_lists
                GROUP BY from_location_id, to_location_id, vehicle_type_id, is_round_trip
            )'
        );
    }

    /* ——— HELPER METHODS ——— */

    /**
     * Toplam fiyat hesapla (gidiş-dönüş için)
     */
    public function getTotalPrice(): float
    {
        if ($this->is_round_trip) {
            return $this->tourism_agency_price * 2;
        }

        return $this->tourism_agency_price;
    }

    /**
     * Gidiş-dönüş fiyatı hesapla
     */
    public function getRoundTripPrice(): float
    {
        return $this->tourism_agency_price * 2;
    }

    /**
     * Tek yön fiyatı
     */
    public function getOneWayPrice(): float
    {
        return $this->tourism_agency_price;
    }

    /**
     * Fiyat formatla
     */
    public function getFormattedPrice(): string
    {
        return number_format($this->tourism_agency_price, 2) . ' ₺';
    }

    /**
     * Gidiş-dönüş fiyatı formatla
     */
    public function getFormattedRoundTripPrice(): string
    {
        return number_format($this->getRoundTripPrice(), 2) . ' ₺';
    }

    /**
     * Bekleme süresi formatla
     */
    public function getFormattedWaitingTime(): string
    {
        if ($this->waiting_minutes <= 0) {
            return 'Bekleme yok';
        }

        if ($this->waiting_minutes < 60) {
            return "{$this->waiting_minutes} dakika";
        }

        $hours = floor($this->waiting_minutes / 60);
        $minutes = $this->waiting_minutes % 60;

        if ($minutes > 0) {
            return "{$hours} saat {$minutes} dakika";
        }

        return "{$hours} saat";
    }

    /**
     * Rota özeti
     */
    public function getRouteSummary(): string
    {
        $from = $this->fromLocation ? $this->fromLocation->getNameInLanguage() : 'Bilinmeyen';
        $to = $this->toLocation ? $this->toLocation->getNameInLanguage() : 'Bilinmeyen';
        $type = $this->vehicleType ? $this->vehicleType->getNameInLanguage() : 'Bilinmeyen';
        $roundTrip = $this->is_round_trip ? ' (Gidiş-Dönüş)' : '';

        return "{$from} → {$to} - {$type}{$roundTrip}";
    }

    /**
     * Fiyat karşılaştırması
     */
    public function isCheaperThan(float $price): bool
    {
        return $this->tourism_agency_price < $price;
    }

    /**
     * Fiyat farkı hesapla
     */
    public function getPriceDifference(float $otherPrice): float
    {
        return $otherPrice - $this->tourism_agency_price;
    }

    /**
     * Fiyat farkı yüzdesi
     */
    public function getPriceDifferencePercentage(float $otherPrice): float
    {
        if ($otherPrice <= 0) return 0;

        return (($otherPrice - $this->tourism_agency_price) / $otherPrice) * 100;
    }
}
