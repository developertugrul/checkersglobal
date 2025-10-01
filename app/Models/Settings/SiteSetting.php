<?php

namespace App\Models\Settings;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;

class SiteSetting extends Model
{
    use HasFactory, HasTranslations;

    protected $table = 'site_settings';

    protected $fillable = [
        'site_name', 'logo_path', 'favicon_path', 'primary_email', 'support_email',
        'primary_phone', 'secondary_phone', 'whatsapp',
        'facebook_url', 'instagram_url', 'twitter_url', 'linkedin_url', 'youtube_url',
        'slogan', 'footer_text', 'address', 'map_embed_url',
        'default_meta_title', 'default_meta_description', 'default_meta_keywords', 'default_meta_image',
    ];

    public $translatable = [
        'slogan', 'footer_text', 'address',
        'default_meta_title', 'default_meta_description', 'default_meta_keywords',
    ];
}


