<?php

namespace App\Models\Extras;

use App\Casts\Decimal;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Translatable\HasTranslations;

class Products extends Model
{
    use HasFactory, SoftDeletes, HasTranslations;

    protected $fillable = [
        'category_id','parent_id','name','description','slug','image',
        'price','discount','is_active','is_featured','created_by','updated_by',
    ];

    public $translatable = ['name', 'description'];

    protected $casts = [
        'is_active'   => 'boolean',
        'is_featured' => 'boolean',
        'price'       => Decimal::class,
        'discount'    => Decimal::class,
    ];

    /* ilişkiler */
    public function category(){ return $this->belongsTo(ProductCategories::class,'category_id'); }
    public function parent()  { return $this->belongsTo(self::class,'parent_id'); }
    public function children(){return $this->hasMany(self::class,'parent_id'); }

    public function createdBy()
    {
        return $this->belongsTo(\App\Models\User::class, 'created_by');
    }

    public function updatedBy()
    {
        return $this->belongsTo(\App\Models\User::class, 'updated_by');
    }

    public function orderedProducts()
    {
        return $this->hasMany(\App\Models\Reservations\ReservationOrderedProduct::class, 'product_id');
    }

}
