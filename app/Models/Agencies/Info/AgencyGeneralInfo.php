<?php

namespace App\Models\Agencies\Info;

use App\Models\Agencies\Agencies;
use App\Models\Files\Images\PhotoGallery;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AgencyGeneralInfo extends Model
{
    use HasFactory;

    protected $fillable = [
        'agency_id',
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
    public function agency(): BelongsTo
    {
        return $this->belongsTo(Agencies::class, 'agency_id');
    }

    public function logoImage(): BelongsTo
    {
        return $this->belongsTo(PhotoGallery::class, 'logo');
    }
}
