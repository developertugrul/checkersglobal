<?php

namespace App\Models\Taxi\Info;

use App\Models\Files\Images\PhotoGallery;
use App\Models\Taxi\TaxiProvider;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TaxiProviderGeneralInfo extends Model
{
    use HasFactory;

    protected $fillable = [
        'taxi_provider_id',
        'logo',
        'email',
        'email2',
        'phone',
        'phone2',
        'address_line_1',
        'address_line_2',
        'zip_code',
        'company_name',
        'tax_office',
        'tax_number',
        'fax',
        'website',
        'is_active',
        'language',
        'timezone',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    /* ——— RELATIONS ——— */
    public function taxiProvider(): BelongsTo
    {
        return $this->belongsTo(TaxiProvider::class, 'taxi_provider_id');
    }

    public function logoImage(): BelongsTo
    {
        return $this->belongsTo(PhotoGallery::class, 'logo');
    }
}
