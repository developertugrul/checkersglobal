<?php

namespace App\Models\Destination;

use App\Casts\Json;
use App\Casts\Decimal;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Spatie\Translatable\HasTranslations;

class Destinations extends Model
{
    use HasFactory, HasTranslations;

    protected $fillable = [
        'osm_id',
        'osm_type',
        'slug',
        'name',
        'description',
        'latitude',
        'longitude',
        'boundary',
        'raw_data',
        'employee_id',
    ];

    public $translatable = ['name', 'description'];

    /**
     * Use Spatie translatable fallback locale automatically when a translation
     * for the current locale does not exist.
     */
    public $useTranslationFallback = true;

    protected $casts = [
        'raw_data' => Json::class,
        'latitude' => Decimal::class,
        'longitude' => Decimal::class,
    ];

    /* ——— RELATIONS ——— */
    public function employee(): BelongsTo
    {
        return $this->belongsTo(User::class, 'employee_id');
    }

    public function fromPriceLists(): HasMany
    {
        return $this->hasMany(\App\Models\Destination\PriceLists::class, 'from_location_id');
    }

    public function toPriceLists(): HasMany
    {
        return $this->hasMany(\App\Models\Destination\PriceLists::class, 'to_location_id');
    }

    /* ——— HELPER METHODS ——— */

    /**
     * Koordinatları array olarak döndür
     */
    public function getCoordinates(): array
    {
        return [
            'lat' => $this->latitude,
            'lng' => $this->longitude
        ];
    }

    /**
     * Koordinatları string olarak döndür
     */
    public function getCoordinatesString(): string
    {
        return "{$this->latitude}, {$this->longitude}";
    }

    /**
     * Google Maps URL'i oluştur
     */
    public function getGoogleMapsUrl(): string
    {
        return "https://www.google.com/maps?q={$this->latitude},{$this->longitude}";
    }

    /**
     * Mesafe hesapla (Haversine formula)
     */
    public function getDistanceFrom(float $lat, float $lng, string $unit = 'km'): float
    {
        $earthRadius = $unit === 'km' ? 6371 : 3959; // km veya miles

        $latFrom = deg2rad($this->latitude);
        $lonFrom = deg2rad($this->longitude);
        $latTo = deg2rad($lat);
        $lonTo = deg2rad($lng);

        $latDelta = $latTo - $latFrom;
        $lonDelta = $lonTo - $lonFrom;

        $angle = 2 * asin(sqrt(pow(sin($latDelta / 2), 2) +
            cos($latFrom) * cos($latTo) * pow(sin($lonDelta / 2), 2)));

        return $angle * $earthRadius;
    }

    /**
     * Yakındaki destinasyonları bul
     */
    public function getNearbyDestinations(float $radius = 50, string $unit = 'km'): \Illuminate\Database\Eloquent\Collection
    {
        return static::where('id', '!=', $this->id)
            ->get()
            ->filter(function ($destination) use ($radius, $unit) {
                return $this->getDistanceFrom($destination->latitude, $destination->longitude, $unit) <= $radius;
            });
    }

    /**
     * Destinasyon adını belirli dilde al
     */
    public function getNameInLanguage(string $locale = 'tr'): string
    {
        if (is_array($this->name)) {
            return $this->name[$locale] ?? $this->name['tr'] ?? $this->name['en'] ?? 'İsimsiz';
        }

        return $this->name;
    }

    /**
     * Display-friendly name with robust locale fallbacks
     */
    public function getDisplayName(?string $locale = null): string
    {
        $locale = $locale ?: app()->getLocale();

        $name = $this->getTranslation('name', $locale, true);
        if (filled($name)) {
            return $name;
        }

        $translations = $this->getTranslations('name');
        $fallbackLocale = config('app.fallback_locale');

        if ($fallbackLocale && filled($translations[$fallbackLocale] ?? null)) {
            return $translations[$fallbackLocale];
        }

        foreach ($translations as $value) {
            if (filled($value)) {
                return $value;
            }
        }

        if (!empty($this->name_sort)) {
            return (string) $this->name_sort;
        }

        if (!empty($this->slug)) {
            return (string) $this->slug;
        }

        return '';
    }

    /**
     * Accessor: $destination->display_name
     */
    public function getDisplayNameAttribute(): string
    {
        return $this->getDisplayName();
    }

    /**
     * Destinasyon açıklamasını belirli dilde al
     */
    public function getDescriptionInLanguage(string $locale = 'tr'): string
    {
        if (is_array($this->description)) {
            return $this->description[$locale] ?? $this->description['tr'] ?? $this->description['en'] ?? '';
        }

        return $this->description;
    }

    /**
     * Destinasyon özeti
     */
    public function getSummary(): string
    {
        $name = $this->getNameInLanguage();
        $coords = $this->getCoordinatesString();

        return "{$name} ({$coords})";
    }

    /**
     * Popüler destinasyon mu?
     */
    public function isPopular(): bool
    {
        // Fiyat listesi sayısına göre popülerlik hesapla
        $priceListCount = $this->fromPriceLists()->count() + $this->toPriceLists()->count();
        return $priceListCount > 10; // 10'dan fazla fiyat listesi varsa popüler
    }

    /**
     * Destinasyon türünü belirle
     */
    public function getType(): string
    {
        if ($this->osm_type === 'node') return 'Şehir';
        if ($this->osm_type === 'way') return 'Cadde/Yol';
        if ($this->osm_type === 'relation') return 'Bölge';

        return 'Bilinmeyen';
    }
}
