<?php

namespace App\Models\Vehicles;

use App\Models\Files\Images\VehicleTypePhoto;
use App\Models\Vehicles\Vehicles as VehicleModel;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Spatie\Translatable\HasTranslations;

class VehicleType extends Model
{
    use HasFactory;
    use HasTranslations;

    protected $fillable = [
        'name',
        'description',
        'icon',
        'is_active',
        'sort_order',
        'luggage_capacity',
        'passenger_capacity',
        'vehicle_types_category_id',
    ];

    protected $table = 'vehicle_types';

    public $translatable = ['name', 'description'];

    protected $casts = [
        'is_active' => 'boolean',
        'sort_order' => 'integer',
        'luggage_capacity' => 'integer',
        'passenger_capacity' => 'integer',
    ];

    public function vehicles(): HasMany
    {
        return $this->hasMany(VehicleModel::class, 'vehicle_type_id', 'id');
    }

    public function photos()   // <-- pivotları döndürsün
    {
        return $this->hasMany(
            VehicleTypePhoto::class,
            'vehicle_type_id',
            'id'
        );
    }

    public function priceLists()
    {
        return $this->hasMany(\App\Models\Destination\PriceLists::class, 'vehicle_type_id');
    }

    public function category()
    {
        return $this->belongsTo(VehicleTypeCategory::class, 'vehicle_types_category_id');
    }

}
