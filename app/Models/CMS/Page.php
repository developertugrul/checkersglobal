<?php

namespace App\Models\CMS;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Translatable\HasTranslations;

class Page extends Model
{
    use HasFactory, SoftDeletes, HasTranslations;

    protected $table = 'pages';

    protected $fillable = [
        'slug',
        'is_published',
        'created_by',
        'updated_by',
        'title',
        'excerpt',
        'content',
        'meta_title',
        'meta_description',
        'meta_keywords',
        'meta_image',
        'canonical_url',
        'published_at',
    ];

    public $translatable = [
        'title', 'excerpt', 'content',
        'meta_title', 'meta_description', 'meta_keywords',
    ];

    protected $casts = [
        'is_published' => 'boolean',
        'published_at' => 'datetime',
    ];

    public function details()
    {
        return $this->hasMany(PageDetail::class, 'page_id');
    }
}


