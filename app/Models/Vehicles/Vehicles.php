<?php

namespace App\Models\Vehicles;

use App\Casts\Json;
use App\Casts\Date;
use App\Models\Reservations\Reservations;
use App\Models\Taxi\TaxiProvider;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use JsonException;
use Laravel\Scout\Searchable;

class Vehicles extends Model
{
    use HasFactory;
    use SoftDeletes;
    use Searchable;

    protected $fillable = [
        'driver_id',
        'vehicle_type_id',
        'taxi_provider_id',
        'is_our_vehicle',
        'license_plate',
        'brand',
        'model',
        'year',
        'seating_capacity',
        'luggage_capacity',
        'fuel_type',
        'transmission_type',
        'color',
        'image',
        'image2',
        'image3',
        'image4',
        'is_available',
        'last_service_date',
        'is_wifi_available',
        'is_air_conditioning_available',
        'is_wheelchair_accessible',
        'is_smoking_allowed',
        'is_pet_allowed',
        'is_cd_player_available',
        'is_radio_available',
        'is_dvd_player_available',
        'is_gps_available',
        'is_airbag_available',
        'is_abs_available',
        'is_central_locking_available',
        'is_alarm_available',
        'is_parking_sensor_available',
        'is_camera_available',
        'is_sunroof_available',
        'is_heated_seats_available',
        'is_roof_rack_available',
        'is_snow_tires_available',
        'is_bicycle_rack_available',
        'is_child_seat_available',
        'is_ski_rack_available',
        'is_snow_chains_available',
        'is_towbar_available',
        'features',
        'notes',
    ];

    protected $casts = [
        'is_our_vehicle' => 'boolean',
        'is_available' => 'boolean',
        'is_wifi_available' => 'boolean',
        'is_air_conditioning_available' => 'boolean',
        'is_wheelchair_accessible' => 'boolean',
        'is_smoking_allowed' => 'boolean',
        'is_pet_allowed' => 'boolean',
        'is_cd_player_available' => 'boolean',
        'is_radio_available' => 'boolean',
        'is_dvd_player_available' => 'boolean',
        'is_gps_available' => 'boolean',
        'is_airbag_available' => 'boolean',
        'is_abs_available' => 'boolean',
        'is_central_locking_available' => 'boolean',
        'is_alarm_available' => 'boolean',
        'is_parking_sensor_available' => 'boolean',
        'is_camera_available' => 'boolean',
        'is_sunroof_available' => 'boolean',
        'is_heated_seats_available' => 'boolean',
        'is_roof_rack_available' => 'boolean',
        'is_snow_tires_available' => 'boolean',
        'is_bicycle_rack_available' => 'boolean',
        'is_child_seat_available' => 'boolean',
        'is_ski_rack_available' => 'boolean',
        'is_snow_chains_available' => 'boolean',
        'is_towbar_available' => 'boolean',
        'last_service_date' => Date::class,
        'features' => Json::class,
        'notes' => Json::class,
    ];

    public function driver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'driver_id', 'id');
    }

    public function vehicleType(): BelongsTo
    {
        return $this->belongsTo(VehicleType::class, 'vehicle_type_id');
    }

    public function taxiProvider(): BelongsTo
    {
        return $this->belongsTo(TaxiProvider::class, 'taxi_provider_id');
    }

    public function reservations(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(Reservations::class, 'vehicle_id');
    }

    public function reservationRejects(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(\App\Models\Reservations\ReservationRejects::class, 'vehicle_id');
    }

    public function getFeaturesAttribute($value): array
    {
        if (is_null($value) || $value === '') {
            return [];
        }

        try {
            return json_decode($value, true, 512, JSON_THROW_ON_ERROR);
        } catch (JsonException $e) {
            return [];
        }
    }

    /**
     * @throws JsonException
     */
    public function setFeaturesAttribute($value): void
    {
        $this->attributes['features'] = json_encode($value, JSON_THROW_ON_ERROR);
    }

    public function getNotesAttribute($value): array
    {
        if (is_null($value) || $value === '') {
            return [];
        }

        try {
            return json_decode($value, true, 512, JSON_THROW_ON_ERROR);
        } catch (JsonException $e) {
            return [];
        }
    }

    /**
     * @throws JsonException
     */
    public function setNotesAttribute($value): void
    {
        $this->attributes['notes'] = json_encode($value, JSON_THROW_ON_ERROR);
    }

    public function toSearchableArray(): array
    {
        return [
            'id' => $this->id,
            'license_plate' => $this->license_plate,
            'brand' => $this->brand,
            'model' => $this->model,
            'year' => $this->year,
            'seating_capacity' => $this->seating_capacity,
            'luggage_capacity' => $this->luggage_capacity,
            'is_available' => $this->is_available,
            'last_service_date' => $this->last_service_date,
            'driver_id' => $this->driver_id,
        ];
    }

    /* ——— HELPER METHODS ——— */

    /**
     * Araç müsait mi?
     */
    public function isAvailable(): bool
    {
        return $this->is_available === true;
    }

    /**
     * Araç kendi aracımız mı?
     */
    public function isOurVehicle(): bool
    {
        return $this->is_our_vehicle === true;
    }

    /**
     * Araç özelliklerini array olarak al
     */
    public function getFeaturesArray(): array
    {
        if (is_array($this->features)) {
            return $this->features;
        }

        if (is_string($this->features)) {
            return json_decode($this->features, true) ?: [];
        }

        return [];
    }

    /**
     * Araç özelliklerini string olarak al
     */
    public function getFeaturesString(): string
    {
        $features = $this->getFeaturesArray();
        return implode(', ', $features);
    }

    /**
     * Araç yaşı hesapla
     */
    public function getAge(): int
    {
        return date('Y') - $this->year;
    }

    /**
     * Araç yaş kategorisi
     */
    public function getAgeCategory(): string
    {
        $age = $this->getAge();

        if ($age <= 2) return 'Yeni';
        if ($age <= 5) return 'Az kullanılmış';
        if ($age <= 10) return 'Orta yaş';
        if ($age <= 15) return 'Eski';

        return 'Çok eski';
    }

    /**
     * Araç özeti
     */
    public function getSummary(): string
    {
        return "{$this->brand} {$this->model} ({$this->year}) - {$this->license_plate}";
    }

    /**
     * Araç kapasitesi özeti
     */
    public function getCapacitySummary(): string
    {
        $passenger = $this->seating_capacity;
        $luggage = $this->luggage_capacity ?: 'Belirtilmemiş';

        return "{$passenger} yolcu, {$luggage} bagaj";
    }

    /**
     * Araç özelliklerini kontrol et
     */
    public function hasFeature(string $feature): bool
    {
        $features = $this->getFeaturesArray();
        return in_array($feature, $features);
    }

    /**
     * Tüm özellikleri al
     */
    public function getAllFeatures(): array
    {
        $features = [];

        // Boolean özellikler
        $booleanFeatures = [
            'is_wifi_available' => 'WiFi',
            'is_air_conditioning_available' => 'Klima',
            'is_wheelchair_accessible' => 'Engelli Erişimi',
            'is_smoking_allowed' => 'Sigara İzni',
            'is_pet_allowed' => 'Evcil Hayvan',
            'is_gps_available' => 'GPS',
            'is_airbag_available' => 'Hava Yastığı',
            'is_abs_available' => 'ABS',
            'is_central_locking_available' => 'Merkezi Kilit',
            'is_alarm_available' => 'Alarm',
            'is_parking_sensor_available' => 'Park Sensörü',
            'is_camera_available' => 'Kamera',
            'is_sunroof_available' => 'Sunroof',
            'is_heated_seats_available' => 'Isıtmalı Koltuk',
            'is_child_seat_available' => 'Çocuk Koltuğu',
        ];

        foreach ($booleanFeatures as $attribute => $label) {
            if ($this->$attribute) {
                $features[] = $label;
            }
        }

        // JSON özellikler
        $jsonFeatures = $this->getFeaturesArray();
        $features = array_merge($features, $jsonFeatures);

        return array_unique($features);
    }

    /**
     * Araç durumu özeti
     */
    public function getStatusSummary(): string
    {
        $status = $this->is_available ? 'Müsait' : 'Müsait Değil';
        $age = $this->getAgeCategory();

        return "{$status} - {$age}";
    }

    /**
     * Son bakım tarihi kontrolü
     */
    public function needsService(): bool
    {
        if (!$this->last_service_date) return true;

        $lastService = \Carbon\Carbon::parse($this->last_service_date);
        $sixMonthsAgo = \Carbon\Carbon::now()->subMonths(6);

        return $lastService->lt($sixMonthsAgo);
    }

    /**
     * Bakım süresi hesapla
     */
    public function getDaysSinceLastService(): int
    {
        if (!$this->last_service_date) return 999;

        $lastService = \Carbon\Carbon::parse($this->last_service_date);
        return $lastService->diffInDays(\Carbon\Carbon::now());
    }
}
