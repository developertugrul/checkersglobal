<?php

namespace App\Models\CMS;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Translatable\HasTranslations;

class PageDetail extends Model
{
    use HasFactory, SoftDeletes, HasTranslations;

    protected $table = 'page_details';

    protected $fillable = [
        'page_id',
        'section_key',
        'position',
        'is_active',
        'title',
        'content',
        'media',
        'meta_title',
        'meta_description',
        'meta_keywords',
    ];

    public $translatable = [
        'title', 'content', 'media', 'meta_title', 'meta_description', 'meta_keywords',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'position' => 'integer',
    ];

    public function page()
    {
        return $this->belongsTo(Page::class, 'page_id');
    }
}


