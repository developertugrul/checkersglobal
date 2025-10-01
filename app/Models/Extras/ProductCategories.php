<?php

namespace App\Models\Extras;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Translatable\HasTranslations;

class ProductCategories extends Model
{
    use HasFactory, SoftDeletes, HasTranslations;

    protected $fillable = [
        'parent_id','name','description','slug','image','is_active',
    ];

    public $translatable = ['name', 'description'];

    protected $casts = [
        'is_active'   => 'boolean',
    ];

    /* ilişkiler */
    public function parent()   { return $this->belongsTo(self::class,'parent_id'); }
    public function children() { return $this->hasMany(self::class,'parent_id'); }
    public function products() { return $this->hasMany(Products::class,'category_id'); }
}
