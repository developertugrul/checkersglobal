<?php

namespace App\Models\Files\Images;

use App\Casts\Json;
use App\Models\Agencies\Agencies;
use App\Models\Taxi\TaxiProvider;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PhotoGallery extends Model
{
    use HasFactory;

    protected $fillable = [
        'agency_id',
        'taxi_provider_id',
        'name',
        'image',
        'thumbnail',
        'slug',
        'alt_text',
        'photo_type',
    ];

    protected $casts = [
        'alt_text' => Json::class,
    ];

    /* ——— RELATIONS ——— */
    public function agency(): BelongsTo
    {
        return $this->belongsTo(Agencies::class, 'agency_id');
    }

    public function taxiProvider(): BelongsTo
    {
        return $this->belongsTo(TaxiProvider::class, 'taxi_provider_id');
    }

    public function vehicleTypePhotos(): HasMany
    {
        return $this->hasMany(VehicleTypePhoto::class, 'photo_gallery_id');
    }

    public function agencyGeneralInfos(): HasMany
    {
        return $this->hasMany(\App\Models\Agencies\Info\AgencyGeneralInfo::class, 'logo');
    }

    public function taxiProviderGeneralInfos(): HasMany
    {
        return $this->hasMany(\App\Models\Taxi\Info\TaxiProviderGeneralInfo::class, 'logo');
    }
}
